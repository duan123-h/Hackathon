import mysql.connector
from langchain_huggingface import HuggingFaceEmbeddings
from langchain_community.vectorstores import FAISS
from langchain_core.documents import Document
from deep_translator import GoogleTranslator
from sentence_transformers import SentenceTransformer
import pyodbc

VECTOR_DB_PATH = "database/vector_db"
def translate_table_name(name):
    dictionary = {
        "tbluser": "Người dùng",
        "tblpublisher": "Nhà xuất bản",
        "tbllanguage": "Ngôn ngữ",
        "tblauthor": "Tác giả",
        "tbldocument": "Tài liệu",
        "tblcategory": "Danh mục",
        "tbldocumentcategory": "Danh mục tài liệu",
        "tblblog": "Bài viết",
        "tblslider": "Trình chiếu",
        "tblmenu": "Menu",
        "tblcomment": "Bình luận",
        "tblblogcomment": "Bình luận bài viết",
        "tblfavoritedocument": "Tài liệu yêu thích",
        "tblcontact": "Liên hệ"
    }
    return dictionary.get(name,name)

def translate_column_name(name):
    column_dictionary = {
        "tbluser.userid": "Mã người dùng",
        "tbluser.avatar": "Ảnh đại diện",
        "tbluser.name": "Tên người dùng",
        "tbluser.address": "Địa chỉ",
        "tbluser.phonenumber": "Số điện thoại",
        "tbluser.username": "Tên đăng nhập",
        "tbluser.password": "Mật khẩu",
        "tbluser.roleid": "Mã vai trò",
        "tbluser.email": "Email",
        "tbluser.createddate": "Ngày tạo tài khoản",
        "tbluser.isactive": "Trạng thái hoạt động",


        "tblpublisher.publisherid": "Mã nhà xuất bản",
        "tblpublisher.name": "Tên nhà xuất bản",
        "tblpublisher.email": "Email nhà xuất bản",
        "tblpublisher.description": "Mô tả nhà xuất bản",


        "tbllanguage.languageid": "Mã ngôn ngữ",
        "tbllanguage.name": "Tên ngôn ngữ",


        "tblauthor.authorid": "Mã tác giả",
        "tblauthor.name": "Tên tác giả",
        "tblauthor.image": "Ảnh tác giả",
        "tblauthor.biography": "Tiểu sử tác giả",


        "tbldocument.documentid": "Mã tài liệu",
        "tbldocument.title": "Tiêu đề tài liệu",
        "tbldocument.authorid": "Mã tác giả",
        "tbldocument.publisherid": "Mã nhà xuất bản",
        "tbldocument.publishdate": "Ngày xuất bản",
        "tbldocument.pagecount": "Số trang",
        "tbldocument.languageid": "Mã ngôn ngữ",
        "tbldocument.image": "Ảnh tài liệu",
        "tbldocument.isactive": "Trạng thái hoạt động",
        "tbldocument.isnew": "Trạng thái mới",
        "tbldocument.documentpath": "Đường dẫn tài liệu",
        "tbldocument.userid": "Mã người dùng",
        "tbldocument.description": "Mô tả tài liệu",
        "tbldocument.maindetail": "nội dung chính, mô tả nội dung chính",
        "tbldocument.createdat": "Ngày tạo",
        "tbldocument.updatedat": "Ngày cập nhật"
    }
    return column_dictionary.get(name,name)
MYSQL_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "hackathon",
}
def fetch_all_data(file_path="data.txt"):
    conn = mysql.connector.connect(**MYSQL_CONFIG)
    cursor = conn.cursor()
    tables = [
        "tblpublisher",
        "tbllanguage",
        "tblauthor",
        "tbldocument"
    ]
    
    all_data = []
    for table in tables:
        cursor.execute(f"SELECT * FROM {table}")
        rows = cursor.fetchall()
        columns = [desc[0] for desc in cursor.description]
        
        for row in rows:
            record = {columns[i]: str(row[i]) for i in range(len(row))}
            text_data = f" table: {translate_table_name(table)} " + ", ".join([f" {translate_column_name(f'{table}.{k}')}: {v}" for k, v in record.items()])
            all_data.append(Document(page_content=text_data))
    cursor.close()
    conn.close()
    return all_data
def create_vector_db(docs, batch_size=32):
    embedding_model = HuggingFaceEmbeddings(model_name="VoVanPhuc/unsup-SimCSE-VietNamese-phobert-base")
    try:
        vector_db = FAISS.load_local(VECTOR_DB_PATH, embeddings=embedding_model)
        print("✅ FAISS loaded from local storage.")
    except:
        vector_db = None
        print("⚠️ No existing FAISS DB found. Creating a new one.")

    for i in range(0, len(docs), batch_size):
        batch_docs = docs[i : i + batch_size]
        batch_db = FAISS.from_documents(batch_docs, embedding_model)
        if vector_db:
            vector_db.merge_from(batch_db)
        else:
            vector_db = batch_db
        print(f"✅ Processed batch {i // batch_size + 1}/{len(docs) // batch_size + 1}")
    vector_db.save_local(VECTOR_DB_PATH)
    return vector_db
def create_vector_db_from_file(file_path):
    with open(file_path, "r", encoding="utf-8") as file:
        docs = [Document(page_content=line.strip()) for line in file.readlines()]
    
    embedding_model = HuggingFaceEmbeddings(model_name="VoVanPhuc/unsup-SimCSE-VietNamese-phobert-base")
    vector_db = FAISS.from_documents(docs, embedding_model)
    vector_db.save_local(VECTOR_DB_PATH)
    return vector_db
if __name__ == "__main__":
    print("🔄 Đang lấy toàn bộ dữ liệu từ MySQL...")
    data = fetch_all_data()
    
    print("✅ Dữ liệu đã lấy xong")
    
    print("🔄 Đang tạo vector database...")
    vector_db = create_vector_db(data, batch_size=2)
    print("✅ Vector database đã lưu!")

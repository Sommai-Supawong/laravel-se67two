# ER Diagram

```mermaid
erDiagram
PROGRAMS ||--o{ ACTIVITIES : has
PROGRAMS ||--o{ ALUMNI : has
PROGRAMS ||--o{ CAREERS : has
PROGRAMS ||--o{ LABS : has
PROGRAMS ||--o{ STUDENT_WORKS : has
PROGRAMS ||--o{ TEACHERS : has
PROGRAMS ||--o{ VIDEOS : has
PROGRAMS ||--o| FOOTER : manages

TEACHERS ||--o{ TEACHER_WORKS : has

PROGRAMS {
int id PK
string program_name_th
string program_name_en
string degree_th
string degree_en
smallint credits_required
text language_th
decimal tuition_fee
year curriculum_year
timestamps timestamps
}

ACTIVITIES {
int id PK
int program_id FK
string title_th
string title_en
text description_th
text description_en
date activity_date
string image_path
string cover_image_path
boolean is_active
int order
timestamps timestamps
}

ALUMNI {
int id PK
int program_id FK
string name_th
string name_en
string position_th
string position_en
string company_th
string company_en
text role_th
text role_en
text biography_th
text biography_en
string image_path
boolean is_active
int order
timestamps timestamps
}

CAREERS {
int id PK
int program_id FK
string title_th
string title_en
text description_th
text description_en
string image_path
boolean is_active
int order
timestamps timestamps
}

LABS {
int id PK
int program_id FK
string name_th
string name_en
string building_th
string building_en
text description_th
text description_en
string image_path
boolean is_active
int order
timestamps timestamps
}

NEWS {
int id PK
string title
text content
string image_path
string link
datetime published_at
timestamps timestamps
}

SLIDERS {
int id PK
string title
string image_url
string url
int order
boolean is_active
timestamps timestamps
}

STUDENT_WORKS {
int id PK
int program_id FK
string title_th
string title_en
text description_th
text description_en
string student_names
year year
string presented_at
string image_path
boolean is_active
timestamps timestamps
}

TEACHERS {
int id PK
int program_id FK
string name_th
string name_en
string position_th
string position_en
string email
string phone
text bio_th
text bio_en
string image_path
boolean is_active
int order
timestamps timestamps
}

TEACHER_WORKS {
int id PK
int teacher_id FK
string title_th
string title_en
text description_th
text description_en
date work_date
string image_path
boolean is_active
int order
timestamps timestamps
}

VIDEOS {
int id PK
int program_id FK
string title_th
string title_en
text description_th
text description_en
string url
string thumbnail_path
boolean is_featured
int order
boolean is_active
timestamps timestamps
}

FOOTER {
int id PK
text program_description_th
text program_description_en
string contact_address_th
string contact_address_en
string contact_phone
string contact_email
string background_color
string text_color
json social_links
json quick_links
json statistics
text copyright_th
text copyright_en
timestamps timestamps
}
```
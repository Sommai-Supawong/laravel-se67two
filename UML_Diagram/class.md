# Visual Class Diagram

## Mermaid.js Class Diagram

```mermaid
classDiagram
class Program {
+id: int
+program_name_th: string
+program_name_en: string
+degree_th: string
+degree_en: string
+credits_required: smallint
+language_th: text
+tuition_fee: decimal
+curriculum_year: year
+timestamps: timestamp
}

class Activity {
+id: int
+program_id: int
+title_th: string
+title_en: string
+description_th: text
+description_en: text
+activity_date: date
+image_path: string
+cover_image_path: string
+is_active: boolean
+order: int
+timestamps: timestamp
}

class Alumni {
+id: int
+program_id: int
+name_th: string
+name_en: string
+position_th: string
+position_en: string
+company_th: string
+company_en: string
+role_th: text
+role_en: text
+biography_th: text
+biography_en: text
+image_path: string
+is_active: boolean
+order: int
+timestamps: timestamp
}

class Career {
+id: int
+program_id: int
+title_th: string
+title_en: string
+description_th: text
+description_en: text
+image_path: string
+is_active: boolean
+order: int
+timestamps: timestamp
}

class Footer {
+id: int
+program_description_th: text
+program_description_en: text
+contact_address_th: string
+contact_address_en: string
+contact_phone: string
+contact_email: string
+background_color: string
+text_color: string
+social_links: json
+quick_links: json
+statistics: json
+copyright_th: text
+copyright_en: text
+timestamps: timestamp
}

class Lab {
+id: int
+program_id: int
+name_th: string
+name_en: string
+building_th: string
+building_en: string
+description_th: text
+description_en: text
+image_path: string
+is_active: boolean
+order: int
+timestamps: timestamp
}

class News {
+id: int
+title: string
+content: text
+image_path: string
+link: string
+published_at: datetime
+timestamps: timestamp
}

class Slider {
+id: int
+title: string
+image_url: string
+url: string
+order: int
+is_active: boolean
+timestamps: timestamp
}

class StudentWork {
+id: int
+program_id: int
+title_th: string
+title_en: string
+description_th: text
+description_en: text
+student_names: string
+year: year
+presented_at: string
+image_path: string
+is_active: boolean
+timestamps: timestamp
}

class Teacher {
+id: int
+program_id: int
+name_th: string
+name_en: string
+position_th: string
+position_en: string
+email: string
+phone: string
+bio_th: text
+bio_en: text
+image_path: string
+is_active: boolean
+order: int
+timestamps: timestamp
}

class TeacherWork {
+id: int
+teacher_id: int
+title_th: string
+title_en: string
+description_th: text
+description_en: text
+work_date: date
+image_path: string
+is_active: boolean
+order: int
+timestamps: timestamp
}

class Video {
+id: int
+program_id: int
+title_th: string
+title_en: string
+description_th: text
+description_en: text
+url: string
+thumbnail_path: string
+is_featured: boolean
+order: int
+is_active: boolean
+timestamps: timestamp
}

Program "1" -- "0..*" Activity : has
Program "1" -- "0..*" Alumni : has
Program "1" -- "0..*" Career : has
Program "1" -- "0..*" Lab : has
Program "1" -- "0..*" StudentWork : has
Program "1" -- "0..*" Teacher : has
Program "1" -- "0..*" Video : has

Teacher "1" -- "0..*" TeacherWork : has

Footer "1" -- "1" Program : manages
```
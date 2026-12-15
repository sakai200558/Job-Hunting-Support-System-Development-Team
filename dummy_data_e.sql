PRAGMA foreign_keys = ON;
INSERT INTO users (id, username, password_hash, role) VALUES
 (1,'teacher01','dummy_hash','teacher'),(2,'s2401','dummy_hash','student'),
 (3,'s2402','dummy_hash','student'),(4,'s2403','dummy_hash','student'),(5,'s2404','dummy_hash','student');

INSERT INTO students (id, user_id, student_number, name, class_name) VALUES
 (1,2,'2401','佐藤 花子','A組'),(2,3,'2402','鈴木 太郎','A組'),
 (3,4,'2403','高橋 美咲','B組'),(4,5,'2404','田中 健一','B組');

INSERT INTO applications (id, student_id, company_name, desired_job, status, next_event_type, next_event_date, created_at, updated_at) VALUES
 (1,1,'株式会社ABC','システムエンジニア','一次面接','INTERVIEW',datetime('now','+3 days'),datetime('now','-10 days'),datetime('now','-1 days')),
 (2,1,'株式会社XYZ','Webエンジニア','書類選考','DOCUMENT',datetime('now','+5 days'),datetime('now','-8 days'),datetime('now','-2 days')),
 (3,3,'合同会社トヨカワ','プログラマー','内定',NULL,NULL,datetime('now','-40 days'),datetime('now','-5 days')),
 (4,3,'株式会社サンプル','営業','辞退',NULL,NULL,datetime('now','-35 days'),datetime('now','-12 days')),
 (5,4,'株式会社テスト','事務','応募済',NULL,NULL,datetime('now','-30 days'),datetime('now','-20 days'));
 
INSERT INTO selection_memos (application_id, memo, created_at) VALUES
 (1,'会社説明会に参加。若手の裁量が大きい印象。',datetime('now','-9 days')),
 (1,'一次面接の日程が決定。逆質問を3つ準備する。',datetime('now','-1 days')),
 (3,'最終面接を終えて内定の連絡あり。条件面を確認中。',datetime('now','-5 days'));
INSERT INTO teacher_notes (student_id, teacher_id, note, created_at) VALUES
 (1,1,'志望動機が抽象的だったので、開発経験と結びつけるよう助言。',datetime('now','-6 days')),
 (4,1,'応募が1社のみ。他の業界も視野に入れるよう面談予定。',datetime('now','-18 days'));

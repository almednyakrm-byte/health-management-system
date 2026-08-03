# نظام إدارة الصحة (تتبع المرضى، المرفق، الإحصائيات)
==========================

### Overview & Project Purpose

نظام إدارة الصحة هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة الصحة في المستشفيات والمؤسسات الصحية. يتيح هذا النظام تتبع المرضى، المرفق، والإحصائيات، مما يساعد في تحسين جودة الرعاية الصحية.

### Project Structure Mapping


.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── patient.py
│   │   ├── facility.py
│   │   └── statistics.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── patient_routes.py
│   │   ├── facility_routes.py
│   │   └── statistics_routes.py
│   ├── __init__.py
│   └── main.py
├── config
│   ├── __init__.py
│   └── database.py
├── requirements.txt
└── tests
    ├── __init__.py
    └── test_patient.py


### Running the Environment using Docker-compose up

1. Install Docker and Docker Compose on your machine.
2. Clone this repository using `git clone`.
3. Navigate to the project directory using `cd`.
4. Run `docker-compose up` to start the containers.
5. Open a web browser and navigate to `http://localhost:5000` to access the application.

### Modules, Tables, and Roles

#### Modules

*   **Patient Management**: تتبع المرضى
*   **Facility Management**: تتبع المرفق
*   **Statistics**: الإحصائيات

#### Tables

*   **patients**: قائمة المرضى
*   **facilities**: قائمة المرفق
*   **statistics**: قائمة الإحصائيات

#### Roles

*   **admin**: مدير النظام
*   **doctor**: طبيب
*   **nurse**: مسعف

### Contact Developer Details

*   **Name**: [Your Name]
*   **Email**: [your email]
*   **Phone**: [your phone number]

### License

This project is licensed under the MIT License.

### Contributing

Contributions are welcome! Please submit a pull request with your changes.

### Acknowledgments

This project was inspired by [Your Inspiration].

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com

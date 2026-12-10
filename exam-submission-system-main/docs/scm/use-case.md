
@startuml
left to right direction

actor Student
actor Administrator

rectangle "Examination Submission Record System" {
    usecase "Login" as UC1
    usecase "View Submission Records" as UC2
    usecase "Add Submission" as UC3
    usecase "Edit Submission" as UC4
    usecase "Delete Submission" as UC5
    usecase "Review Submission" as UC6
    usecase "Accept / Reject Submission" as UC7
}

Student --> UC1
Student --> UC2
Student --> UC3
Student --> UC4
Student --> UC5

Administrator --> UC1
Administrator --> UC2
Administrator --> UC6
Administrator --> UC7

@enduml

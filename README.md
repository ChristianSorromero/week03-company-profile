# 🏍️ Mobloop — Company Profile Website

**Fast. Safe. Reliable.** A modern motorcycle ride-hailing and delivery platform, inspired by Angkas, built to help people move across the city — and move things across the city — without the wait.

---

## 1. Project Title

**Mobloop: A Motorcycle Transport Company Profile Website**

Mobloop is a responsive, mobile-first company profile website for a motorcycle transport startup offering ride-hailing, parcel delivery, food delivery, and business logistics services. Built with **Laravel**, **Blade**, and **Tailwind CSS**, the site presents Mobloop's brand, services, and story through a clean, modern, tech-startup-style interface.
---

## 2. Introduction  

### What is a Company Profile Website?  
A Company Profile Website is an online platform that represents a business, showcasing its identity, services, mission, and contact details. It serves as a digital presence where customers can learn more about the company.

### Why businesses need one  
Businesses need a company profile website to establish credibility, improve visibility, and connect with customers. It acts as a marketing tool that is accessible anytime and anywhere.

### Purpose of the project  
The purpose of this project is to develop a professional company profile website for **Mobloop**, a motorcycle transport service similar to Angkas. The website highlights the company’s services, background, and contact information using Laravel’s MVC architecture.

---

## 3. Objectives  

- To create a responsive and user-friendly company profile website  
- To implement Laravel MVC architecture effectively  
- To demonstrate routing, controllers, and Blade templating  
- To showcase Mobloop’s services and brand identity  
- To apply clean UI/UX design principles  

---

## 4. MVC Architecture  

### What is MVC?  
MVC (Model-View-Controller) is a design pattern that separates an application into three main components:  
- **Model** – handles data and business logic  
- **View** – displays the UI  
- **Controller** – processes user input and connects Model & View  

### Why Laravel uses MVC  
Laravel uses MVC to organize code efficiently, making applications easier to maintain, scale, and debug.

### Advantages of MVC  
- Separation of concerns  
- Easier debugging and maintenance  
- Scalable architecture  
- Reusable components  

### Simple Diagram  

```
Browser
   │
   ▼
Route
   │
   ▼
Controller
   │
   ▼
Blade View
   │
   ▼
Response to Browser
```

---

## 5. Laravel Routing  

### What is Routing?  
Routing defines how URLs are handled in the application and connects them to specific controller actions.

### Named Routes  
Named routes allow easier referencing of routes within the application.

### GET Requests  
GET requests retrieve data from the server and display pages.

### Route Definitions  

![Routes Screenshot](screenshots/route.png)

---

## 6. Controllers  

### Purpose of Controllers  
Controllers handle the logic between routes and views.

### Benefits of Controllers  
- Organizes application logic  
- Keeps routes clean  
- Improves code readability  

### Controller Methods  

![Controller Screenshot](screenshots/controller.png)

---

## 7. Blade Templating Engine  

### Blade Layouts  
Blade allows reusable layouts for consistent UI.

### Blade Components  
Reusable UI parts like navbar and footer.

### Blade Directives  

![Blade Layout](screenshots/layout.png)

### Key Directives  
- `@extends` – inherit layout  
- `@section` – define content  
- `@yield` – display content  
- `@include` – include components  

---

## 8. Laravel Folder Structure  

- **app/** – Contains controllers and application logic  
- **routes/** – Defines application routes  
- **resources/** – Contains views and assets  
- **public/** – Publicly accessible files (CSS, JS, images)  
- **bootstrap/** – App bootstrapping files  
- **config/** – Configuration settings  

---

## 9. Screenshots  

### Home Page  
![Home](screenshots/homepage.png)

### About Page  
![About](screenshots/about.png)

### Services Page  
![Services](screenshots/services.png)

### Contact Page  
![Contact](screenshots/contacts.png)

### Navigation Bar  
![Navbar](screenshots/navbar.png)

### Footer  
![Footer](screenshots/footer.png)

### Route Definitions  
![Routes](screenshots/route.png)

### Controller  
![Controller](screenshots/controller.png)

### Blade Layout  
![Blade](screenshots/layout.png)

---

## 10. Problems Encountered  

1. Assets (media) not loading properly 
2. Page not updating after changes (not included in commit). 
3. Blade syntax errors  

---

## 11. Solutions  

- Simply put the media folder inside the public folder.  
- The issue was resolved by checking Git status, adding missing files, committing, and pushing the updates to ensure the changes were included. 
- Corrected Blade syntax such as missing `@endsection`  

---

## 12. Reflection  

During the development of the Mobloop Company Profile Website, I learned the importance of the MVC architecture in building organized and scalable web applications. MVC separates the application into three main parts: Model, View, and Controller. This separation makes it easier to manage code because each part has its own responsibility. The Model handles the data, the View is responsible for the user interface, and the Controller connects the two by processing requests.

One of the key lessons I learned is the importance of separation of concerns. Instead of placing all logic in one file, Laravel allows developers to distribute tasks properly. This makes debugging easier and improves collaboration since different developers can work on different parts of the system without conflict.

Routes, controllers, and views work together in a structured flow. When a user accesses a URL, the route determines which controller method will handle the request. The controller then processes the request and returns a view. The Blade view displays the content to the user. This flow ensures that the system remains organized and easy to understand.

This architecture can be applied to larger enterprise systems because it promotes scalability and maintainability. Large applications often require multiple developers and complex features, and MVC ensures that the system remains structured. By using MVC, developers can easily add new features, update existing ones, and maintain performance.

Overall, this project helped me understand how professional web applications are structured and how Laravel simplifies development using MVC.

---

## 13. References  

Laravel Documentation. (2024). *Laravel Official Documentation*. https://laravel.com/docs  

PHP Documentation. (2024). *PHP Manual*. https://www.php.net/docs.php  

Mozilla Developer Network. (2024). *MDN Web Docs*. https://developer.mozilla.org  

Tailwind CSS. (2024). *Tailwind Documentation*. https://tailwindcss.com/docs  

---
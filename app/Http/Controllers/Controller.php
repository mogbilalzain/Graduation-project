<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Admission and Registration System API",
 *     version="1.0.0",
 *     description="RESTful API for university admission and course registration system",
 *     @OA\Contact(
 *         email="admin@admission.edu",
 *         name="API Support"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost/api",
 *     description="Local development server"
 * )
 * 
 * @OA\Server(
 *     url="https://admission.edu/api",
 *     description="Production server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Laravel Sanctum authentication"
 * )
 * 
 * @OA\Tag(
 *     name="Authentication",
 *     description="User authentication endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Students",
 *     description="Student management"
 * )
 * 
 * @OA\Tag(
 *     name="Faculty",
 *     description="Faculty management"
 * )
 * 
 * @OA\Tag(
 *     name="Departments",
 *     description="Department management"
 * )
 * 
 * @OA\Tag(
 *     name="Programs",
 *     description="Academic program management"
 * )
 * 
 * @OA\Tag(
 *     name="Courses",
 *     description="Course management"
 * )
 * 
 * @OA\Tag(
 *     name="Terms",
 *     description="Academic term/semester management"
 * )
 * 
 * @OA\Tag(
 *     name="Admissions",
 *     description="Application and admission process"
 * )
 * 
 * @OA\Tag(
 *     name="Enrollments",
 *     description="Course registration and enrollment"
 * )
 * 
 * @OA\Tag(
 *     name="Grades",
 *     description="Grade management and GPA calculation"
 * )
 * 
 * @OA\Tag(
 *     name="Reports",
 *     description="Report generation and export"
 * )
 */
abstract class Controller
{
    //
}

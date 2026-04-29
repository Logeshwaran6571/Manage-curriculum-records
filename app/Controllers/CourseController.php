<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;

class CourseController extends BaseController
{
    protected $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard';
        
        // Stats
        $data['total_courses'] = $this->courseModel->countAll();
        $data['active_courses'] = $this->courseModel->where('status', 'Active')->countAllResults();
        $data['inactive_courses'] = $this->courseModel->where('status', 'Inactive')->countAllResults();
        
        // Dept Stats
        $dept_stats = $this->courseModel->select('department, COUNT(*) as total')
                                        ->groupBy('department')
                                        ->findAll();
        $data['dept_labels'] = array_column($dept_stats, 'department');
        $data['dept_counts'] = array_column($dept_stats, 'total');

        // Semester Stats
        $sem_stats = $this->courseModel->select('semester, COUNT(*) as total')
                                        ->groupBy('semester')
                                        ->orderBy('semester', 'ASC')
                                        ->findAll();
        $data['sem_labels'] = array_map(function($val) { return "Semester " . $val; }, array_column($sem_stats, 'semester'));
        $data['sem_counts'] = array_column($sem_stats, 'total');

        // Session usage example: Retrieve the last added course name
        $data['last_added'] = session()->get('last_added_course');

        return view('dashboard', $data);
    }

    public function index()
    {
        $data['title'] = 'Course List';
        $data['courses'] = $this->courseModel->findAll();
        
        return view('courses/list', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Course';
        return view('courses/create', $data);
    }

    public function store()
    {
        $input = $this->request->getPost();
        
        if (!$this->courseModel->save($input)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->courseModel->errors())
                ->with('notification_timeout', 7600);
        }

        // Session usage example: Store the last added course name
        session()->set('last_added_course', $input['course_name']);

        return redirect()->to('/courses')
            ->with('success', 'Course created successfully')
            ->with('notification_timeout', 4200);
    }

    public function edit($id)
    {
        $course = $this->courseModel->find($id);
        if (!$course) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Course not found: ' . $id);
        }
        
        $data['title'] = 'Edit Course';
        $data['course'] = $course;
        return view('courses/edit', $data);
    }

    public function update($id)
    {
        $input = $this->request->getPost();
        $input['id'] = $id;

        if (!$this->courseModel->update($id, $input)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->courseModel->errors())
                ->with('notification_timeout', 7600);
        }

        return redirect()->to('/courses')
            ->with('info', 'Course updated successfully')
            ->with('notification_timeout', 4200);
    }

    public function delete($id)
    {
        if ($this->courseModel->delete($id)) {
            return redirect()->to('/courses')
                ->with('success', 'Course deleted successfully')
                ->with('notification_timeout', 4200);
        }
        return redirect()->to('/courses')
            ->with('error', 'Failed to delete course')
            ->with('notification_timeout', 6200);
    }
}

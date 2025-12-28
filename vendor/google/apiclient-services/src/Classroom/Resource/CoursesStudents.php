<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\ClassroomEmpty;
use Google\Service\Classroom\ListStudentsResponse;
use Google\Service\Classroom\Student;


class CoursesStudents extends \Google\Service\Resource
{
  
  public function create($courseId, Student $postBody, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Student::class);
  }
  
  public function delete($courseId, $userId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ClassroomEmpty::class);
  }
  
  public function get($courseId, $userId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Student::class);
  }
  
  public function listCoursesStudents($courseId, $optParams = [])
  {
    $params = ['courseId' => $courseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListStudentsResponse::class);
  }
}


class_alias(CoursesStudents::class, 'Google_Service_Classroom_Resource_CoursesStudents');

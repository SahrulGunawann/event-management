<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\ClassroomEmpty;
use Google\Service\Classroom\CourseAlias;
use Google\Service\Classroom\ListCourseAliasesResponse;


class CoursesAliases extends \Google\Service\Resource
{
  
  public function create($courseId, CourseAlias $postBody, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CourseAlias::class);
  }
  
  public function delete($courseId, $alias, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'alias' => $alias];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ClassroomEmpty::class);
  }
  
  public function listCoursesAliases($courseId, $optParams = [])
  {
    $params = ['courseId' => $courseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCourseAliasesResponse::class);
  }
}


class_alias(CoursesAliases::class, 'Google_Service_Classroom_Resource_CoursesAliases');

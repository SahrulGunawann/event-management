<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\AddOnContext;


class CoursesPosts extends \Google\Service\Resource
{
  
  public function getAddOnContext($courseId, $postId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('getAddOnContext', [$params], AddOnContext::class);
  }
}


class_alias(CoursesPosts::class, 'Google_Service_Classroom_Resource_CoursesPosts');

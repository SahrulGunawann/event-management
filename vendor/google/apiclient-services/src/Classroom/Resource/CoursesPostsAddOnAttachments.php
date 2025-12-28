<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\AddOnAttachment;
use Google\Service\Classroom\ClassroomEmpty;
use Google\Service\Classroom\ListAddOnAttachmentsResponse;


class CoursesPostsAddOnAttachments extends \Google\Service\Resource
{
  
  public function create($courseId, $postId, AddOnAttachment $postBody, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AddOnAttachment::class);
  }
  
  public function delete($courseId, $postId, $attachmentId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId, 'attachmentId' => $attachmentId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ClassroomEmpty::class);
  }
  
  public function get($courseId, $postId, $attachmentId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId, 'attachmentId' => $attachmentId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AddOnAttachment::class);
  }
  
  public function listCoursesPostsAddOnAttachments($courseId, $postId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAddOnAttachmentsResponse::class);
  }
  
  public function patch($courseId, $postId, $attachmentId, AddOnAttachment $postBody, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId, 'attachmentId' => $attachmentId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AddOnAttachment::class);
  }
}


class_alias(CoursesPostsAddOnAttachments::class, 'Google_Service_Classroom_Resource_CoursesPostsAddOnAttachments');

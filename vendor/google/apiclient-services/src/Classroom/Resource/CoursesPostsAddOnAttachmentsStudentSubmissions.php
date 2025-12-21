<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\AddOnAttachmentStudentSubmission;


class CoursesPostsAddOnAttachmentsStudentSubmissions extends \Google\Service\Resource
{
  
  public function get($courseId, $postId, $attachmentId, $submissionId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId, 'attachmentId' => $attachmentId, 'submissionId' => $submissionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AddOnAttachmentStudentSubmission::class);
  }
  
  public function patch($courseId, $postId, $attachmentId, $submissionId, AddOnAttachmentStudentSubmission $postBody, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'postId' => $postId, 'attachmentId' => $attachmentId, 'submissionId' => $submissionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AddOnAttachmentStudentSubmission::class);
  }
}


class_alias(CoursesPostsAddOnAttachmentsStudentSubmissions::class, 'Google_Service_Classroom_Resource_CoursesPostsAddOnAttachmentsStudentSubmissions');

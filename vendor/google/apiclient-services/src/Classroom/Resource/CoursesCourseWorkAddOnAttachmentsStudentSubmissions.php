<?php


namespace Google\Service\Classroom\Resource;

use Google\Service\Classroom\AddOnAttachmentStudentSubmission;


class CoursesCourseWorkAddOnAttachmentsStudentSubmissions extends \Google\Service\Resource
{
  
  public function get($courseId, $itemId, $attachmentId, $submissionId, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'itemId' => $itemId, 'attachmentId' => $attachmentId, 'submissionId' => $submissionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AddOnAttachmentStudentSubmission::class);
  }
  
  public function patch($courseId, $itemId, $attachmentId, $submissionId, AddOnAttachmentStudentSubmission $postBody, $optParams = [])
  {
    $params = ['courseId' => $courseId, 'itemId' => $itemId, 'attachmentId' => $attachmentId, 'submissionId' => $submissionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AddOnAttachmentStudentSubmission::class);
  }
}


class_alias(CoursesCourseWorkAddOnAttachmentsStudentSubmissions::class, 'Google_Service_Classroom_Resource_CoursesCourseWorkAddOnAttachmentsStudentSubmissions');

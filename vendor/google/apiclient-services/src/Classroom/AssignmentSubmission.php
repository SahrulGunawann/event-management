<?php


namespace Google\Service\Classroom;

class AssignmentSubmission extends \Google\Collection
{
  protected $collection_key = 'attachments';
  protected $attachmentsType = Attachment::class;
  protected $attachmentsDataType = 'array';

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
}


class_alias(AssignmentSubmission::class, 'Google_Service_Classroom_AssignmentSubmission');

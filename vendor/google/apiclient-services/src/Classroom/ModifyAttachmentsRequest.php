<?php


namespace Google\Service\Classroom;

class ModifyAttachmentsRequest extends \Google\Collection
{
  protected $collection_key = 'addAttachments';
  protected $addAttachmentsType = Attachment::class;
  protected $addAttachmentsDataType = 'array';

  
  public function setAddAttachments($addAttachments)
  {
    $this->addAttachments = $addAttachments;
  }
  
  public function getAddAttachments()
  {
    return $this->addAttachments;
  }
}


class_alias(ModifyAttachmentsRequest::class, 'Google_Service_Classroom_ModifyAttachmentsRequest');

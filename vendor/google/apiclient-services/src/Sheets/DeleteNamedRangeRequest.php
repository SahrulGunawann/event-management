<?php


namespace Google\Service\Sheets;

class DeleteNamedRangeRequest extends \Google\Model
{
  
  public $namedRangeId;

  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
  }
}


class_alias(DeleteNamedRangeRequest::class, 'Google_Service_Sheets_DeleteNamedRangeRequest');

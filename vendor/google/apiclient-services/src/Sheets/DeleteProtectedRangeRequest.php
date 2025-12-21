<?php


namespace Google\Service\Sheets;

class DeleteProtectedRangeRequest extends \Google\Model
{
  
  public $protectedRangeId;

  
  public function setProtectedRangeId($protectedRangeId)
  {
    $this->protectedRangeId = $protectedRangeId;
  }
  
  public function getProtectedRangeId()
  {
    return $this->protectedRangeId;
  }
}


class_alias(DeleteProtectedRangeRequest::class, 'Google_Service_Sheets_DeleteProtectedRangeRequest');

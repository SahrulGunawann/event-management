<?php


namespace Google\Service\Sheets;

class DeleteDuplicatesResponse extends \Google\Model
{
  
  public $duplicatesRemovedCount;

  
  public function setDuplicatesRemovedCount($duplicatesRemovedCount)
  {
    $this->duplicatesRemovedCount = $duplicatesRemovedCount;
  }
  
  public function getDuplicatesRemovedCount()
  {
    return $this->duplicatesRemovedCount;
  }
}


class_alias(DeleteDuplicatesResponse::class, 'Google_Service_Sheets_DeleteDuplicatesResponse');

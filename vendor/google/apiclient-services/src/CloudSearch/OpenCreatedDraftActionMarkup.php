<?php


namespace Google\Service\CloudSearch;

class OpenCreatedDraftActionMarkup extends \Google\Model
{
  
  public $draftId;
  
  public $draftStorageId;
  
  public $draftThreadId;
  
  public $draftThreadServerPermId;

  
  public function setDraftId($draftId)
  {
    $this->draftId = $draftId;
  }
  
  public function getDraftId()
  {
    return $this->draftId;
  }
  
  public function setDraftStorageId($draftStorageId)
  {
    $this->draftStorageId = $draftStorageId;
  }
  
  public function getDraftStorageId()
  {
    return $this->draftStorageId;
  }
  
  public function setDraftThreadId($draftThreadId)
  {
    $this->draftThreadId = $draftThreadId;
  }
  
  public function getDraftThreadId()
  {
    return $this->draftThreadId;
  }
  
  public function setDraftThreadServerPermId($draftThreadServerPermId)
  {
    $this->draftThreadServerPermId = $draftThreadServerPermId;
  }
  
  public function getDraftThreadServerPermId()
  {
    return $this->draftThreadServerPermId;
  }
}


class_alias(OpenCreatedDraftActionMarkup::class, 'Google_Service_CloudSearch_OpenCreatedDraftActionMarkup');

<?php


namespace Google\Service\Chromewebstore;

class FetchItemStatusResponse extends \Google\Model
{
  
  public const LAST_ASYNC_UPLOAD_STATE_UPLOAD_STATE_UNSPECIFIED = 'UPLOAD_STATE_UNSPECIFIED';
  
  public const LAST_ASYNC_UPLOAD_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const LAST_ASYNC_UPLOAD_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const LAST_ASYNC_UPLOAD_STATE_FAILED = 'FAILED';
  
  public const LAST_ASYNC_UPLOAD_STATE_NOT_FOUND = 'NOT_FOUND';
  
  public $itemId;
  
  public $lastAsyncUploadState;
  
  public $name;
  
  public $publicKey;
  protected $publishedItemRevisionStatusType = ItemRevisionStatus::class;
  protected $publishedItemRevisionStatusDataType = '';
  protected $submittedItemRevisionStatusType = ItemRevisionStatus::class;
  protected $submittedItemRevisionStatusDataType = '';
  
  public $takenDown;
  
  public $warned;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setLastAsyncUploadState($lastAsyncUploadState)
  {
    $this->lastAsyncUploadState = $lastAsyncUploadState;
  }
  
  public function getLastAsyncUploadState()
  {
    return $this->lastAsyncUploadState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setPublishedItemRevisionStatus(ItemRevisionStatus $publishedItemRevisionStatus)
  {
    $this->publishedItemRevisionStatus = $publishedItemRevisionStatus;
  }
  
  public function getPublishedItemRevisionStatus()
  {
    return $this->publishedItemRevisionStatus;
  }
  
  public function setSubmittedItemRevisionStatus(ItemRevisionStatus $submittedItemRevisionStatus)
  {
    $this->submittedItemRevisionStatus = $submittedItemRevisionStatus;
  }
  
  public function getSubmittedItemRevisionStatus()
  {
    return $this->submittedItemRevisionStatus;
  }
  
  public function setTakenDown($takenDown)
  {
    $this->takenDown = $takenDown;
  }
  
  public function getTakenDown()
  {
    return $this->takenDown;
  }
  
  public function setWarned($warned)
  {
    $this->warned = $warned;
  }
  
  public function getWarned()
  {
    return $this->warned;
  }
}


class_alias(FetchItemStatusResponse::class, 'Google_Service_Chromewebstore_FetchItemStatusResponse');

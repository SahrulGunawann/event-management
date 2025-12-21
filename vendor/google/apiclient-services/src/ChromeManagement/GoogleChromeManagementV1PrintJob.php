<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1PrintJob extends \Google\Model
{
  
  public const COLOR_MODE_COLOR_MODE_UNSPECIFIED = 'COLOR_MODE_UNSPECIFIED';
  
  public const COLOR_MODE_BLACK_AND_WHITE = 'BLACK_AND_WHITE';
  
  public const COLOR_MODE_COLOR = 'COLOR';
  
  public const DUPLEX_MODE_DUPLEX_MODE_UNSPECIFIED = 'DUPLEX_MODE_UNSPECIFIED';
  
  public const DUPLEX_MODE_ONE_SIDED = 'ONE_SIDED';
  
  public const DUPLEX_MODE_TWO_SIDED_LONG_EDGE = 'TWO_SIDED_LONG_EDGE';
  
  public const DUPLEX_MODE_TWO_SIDED_SHORT_EDGE = 'TWO_SIDED_SHORT_EDGE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PRINTED = 'PRINTED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $colorMode;
  
  public $completeTime;
  
  public $copyCount;
  
  public $createTime;
  
  public $documentPageCount;
  
  public $duplexMode;
  
  public $id;
  
  public $printer;
  
  public $printerId;
  
  public $state;
  
  public $title;
  
  public $userEmail;
  
  public $userId;

  
  public function setColorMode($colorMode)
  {
    $this->colorMode = $colorMode;
  }
  
  public function getColorMode()
  {
    return $this->colorMode;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCopyCount($copyCount)
  {
    $this->copyCount = $copyCount;
  }
  
  public function getCopyCount()
  {
    return $this->copyCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDocumentPageCount($documentPageCount)
  {
    $this->documentPageCount = $documentPageCount;
  }
  
  public function getDocumentPageCount()
  {
    return $this->documentPageCount;
  }
  
  public function setDuplexMode($duplexMode)
  {
    $this->duplexMode = $duplexMode;
  }
  
  public function getDuplexMode()
  {
    return $this->duplexMode;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPrinter($printer)
  {
    $this->printer = $printer;
  }
  
  public function getPrinter()
  {
    return $this->printer;
  }
  
  public function setPrinterId($printerId)
  {
    $this->printerId = $printerId;
  }
  
  public function getPrinterId()
  {
    return $this->printerId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleChromeManagementV1PrintJob::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1PrintJob');

<?php


namespace Google\Service\Logging;

class CopyLogEntriesResponse extends \Google\Model
{
  
  public $logEntriesCopiedCount;

  
  public function setLogEntriesCopiedCount($logEntriesCopiedCount)
  {
    $this->logEntriesCopiedCount = $logEntriesCopiedCount;
  }
  
  public function getLogEntriesCopiedCount()
  {
    return $this->logEntriesCopiedCount;
  }
}


class_alias(CopyLogEntriesResponse::class, 'Google_Service_Logging_CopyLogEntriesResponse');

<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2HybridInspectStatistics extends \Google\Model
{
  
  public $abortedCount;
  
  public $pendingCount;
  
  public $processedCount;

  
  public function setAbortedCount($abortedCount)
  {
    $this->abortedCount = $abortedCount;
  }
  
  public function getAbortedCount()
  {
    return $this->abortedCount;
  }
  
  public function setPendingCount($pendingCount)
  {
    $this->pendingCount = $pendingCount;
  }
  
  public function getPendingCount()
  {
    return $this->pendingCount;
  }
  
  public function setProcessedCount($processedCount)
  {
    $this->processedCount = $processedCount;
  }
  
  public function getProcessedCount()
  {
    return $this->processedCount;
  }
}


class_alias(GooglePrivacyDlpV2HybridInspectStatistics::class, 'Google_Service_DLP_GooglePrivacyDlpV2HybridInspectStatistics');

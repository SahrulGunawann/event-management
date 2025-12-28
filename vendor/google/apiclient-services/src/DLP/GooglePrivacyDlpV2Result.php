<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Result extends \Google\Collection
{
  protected $collection_key = 'infoTypeStats';
  protected $hybridStatsType = GooglePrivacyDlpV2HybridInspectStatistics::class;
  protected $hybridStatsDataType = '';
  protected $infoTypeStatsType = GooglePrivacyDlpV2InfoTypeStats::class;
  protected $infoTypeStatsDataType = 'array';
  
  public $numRowsProcessed;
  
  public $processedBytes;
  
  public $totalEstimatedBytes;

  
  public function setHybridStats(GooglePrivacyDlpV2HybridInspectStatistics $hybridStats)
  {
    $this->hybridStats = $hybridStats;
  }
  
  public function getHybridStats()
  {
    return $this->hybridStats;
  }
  
  public function setInfoTypeStats($infoTypeStats)
  {
    $this->infoTypeStats = $infoTypeStats;
  }
  
  public function getInfoTypeStats()
  {
    return $this->infoTypeStats;
  }
  
  public function setNumRowsProcessed($numRowsProcessed)
  {
    $this->numRowsProcessed = $numRowsProcessed;
  }
  
  public function getNumRowsProcessed()
  {
    return $this->numRowsProcessed;
  }
  
  public function setProcessedBytes($processedBytes)
  {
    $this->processedBytes = $processedBytes;
  }
  
  public function getProcessedBytes()
  {
    return $this->processedBytes;
  }
  
  public function setTotalEstimatedBytes($totalEstimatedBytes)
  {
    $this->totalEstimatedBytes = $totalEstimatedBytes;
  }
  
  public function getTotalEstimatedBytes()
  {
    return $this->totalEstimatedBytes;
  }
}


class_alias(GooglePrivacyDlpV2Result::class, 'Google_Service_DLP_GooglePrivacyDlpV2Result');

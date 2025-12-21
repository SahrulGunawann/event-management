<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CalculateIssueModelStatsResponse extends \Google\Model
{
  protected $currentStatsType = GoogleCloudContactcenterinsightsV1IssueModelLabelStats::class;
  protected $currentStatsDataType = '';

  
  public function setCurrentStats(GoogleCloudContactcenterinsightsV1IssueModelLabelStats $currentStats)
  {
    $this->currentStats = $currentStats;
  }
  
  public function getCurrentStats()
  {
    return $this->currentStats;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1CalculateIssueModelStatsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CalculateIssueModelStatsResponse');

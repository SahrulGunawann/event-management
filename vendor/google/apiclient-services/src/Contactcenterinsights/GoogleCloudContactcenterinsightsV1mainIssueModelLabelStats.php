<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIssueModelLabelStats extends \Google\Model
{
  
  public $analyzedConversationsCount;
  protected $issueStatsType = GoogleCloudContactcenterinsightsV1mainIssueModelLabelStatsIssueStats::class;
  protected $issueStatsDataType = 'map';
  
  public $unclassifiedConversationsCount;

  
  public function setAnalyzedConversationsCount($analyzedConversationsCount)
  {
    $this->analyzedConversationsCount = $analyzedConversationsCount;
  }
  
  public function getAnalyzedConversationsCount()
  {
    return $this->analyzedConversationsCount;
  }
  
  public function setIssueStats($issueStats)
  {
    $this->issueStats = $issueStats;
  }
  
  public function getIssueStats()
  {
    return $this->issueStats;
  }
  
  public function setUnclassifiedConversationsCount($unclassifiedConversationsCount)
  {
    $this->unclassifiedConversationsCount = $unclassifiedConversationsCount;
  }
  
  public function getUnclassifiedConversationsCount()
  {
    return $this->unclassifiedConversationsCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIssueModelLabelStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIssueModelLabelStats');

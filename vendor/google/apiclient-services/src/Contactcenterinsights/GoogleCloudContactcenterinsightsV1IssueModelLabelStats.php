<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1IssueModelLabelStats extends \Google\Model
{
  
  public $analyzedConversationsCount;
  protected $issueStatsType = GoogleCloudContactcenterinsightsV1IssueModelLabelStatsIssueStats::class;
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


class_alias(GoogleCloudContactcenterinsightsV1IssueModelLabelStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1IssueModelLabelStats');

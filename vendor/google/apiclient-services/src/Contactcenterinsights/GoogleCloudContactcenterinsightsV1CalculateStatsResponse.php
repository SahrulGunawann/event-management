<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CalculateStatsResponse extends \Google\Model
{
  
  public $averageDuration;
  
  public $averageTurnCount;
  
  public $conversationCount;
  protected $conversationCountTimeSeriesType = GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeries::class;
  protected $conversationCountTimeSeriesDataType = '';
  
  public $customHighlighterMatches;
  
  public $issueMatches;
  protected $issueMatchesStatsType = GoogleCloudContactcenterinsightsV1IssueModelLabelStatsIssueStats::class;
  protected $issueMatchesStatsDataType = 'map';
  
  public $smartHighlighterMatches;

  
  public function setAverageDuration($averageDuration)
  {
    $this->averageDuration = $averageDuration;
  }
  
  public function getAverageDuration()
  {
    return $this->averageDuration;
  }
  
  public function setAverageTurnCount($averageTurnCount)
  {
    $this->averageTurnCount = $averageTurnCount;
  }
  
  public function getAverageTurnCount()
  {
    return $this->averageTurnCount;
  }
  
  public function setConversationCount($conversationCount)
  {
    $this->conversationCount = $conversationCount;
  }
  
  public function getConversationCount()
  {
    return $this->conversationCount;
  }
  
  public function setConversationCountTimeSeries(GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeries $conversationCountTimeSeries)
  {
    $this->conversationCountTimeSeries = $conversationCountTimeSeries;
  }
  
  public function getConversationCountTimeSeries()
  {
    return $this->conversationCountTimeSeries;
  }
  
  public function setCustomHighlighterMatches($customHighlighterMatches)
  {
    $this->customHighlighterMatches = $customHighlighterMatches;
  }
  
  public function getCustomHighlighterMatches()
  {
    return $this->customHighlighterMatches;
  }
  
  public function setIssueMatches($issueMatches)
  {
    $this->issueMatches = $issueMatches;
  }
  
  public function getIssueMatches()
  {
    return $this->issueMatches;
  }
  
  public function setIssueMatchesStats($issueMatchesStats)
  {
    $this->issueMatchesStats = $issueMatchesStats;
  }
  
  public function getIssueMatchesStats()
  {
    return $this->issueMatchesStats;
  }
  
  public function setSmartHighlighterMatches($smartHighlighterMatches)
  {
    $this->smartHighlighterMatches = $smartHighlighterMatches;
  }
  
  public function getSmartHighlighterMatches()
  {
    return $this->smartHighlighterMatches;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1CalculateStatsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CalculateStatsResponse');

<?php


namespace Google\Service\Dfareporting;

class TvCampaignTimepoint extends \Google\Model
{
  
  public const DATE_WINDOW_WEEKS_UNSPECIFIED = 'WEEKS_UNSPECIFIED';
  
  public const DATE_WINDOW_WEEKS_ONE = 'WEEKS_ONE';
  
  public const DATE_WINDOW_WEEKS_FOUR = 'WEEKS_FOUR';
  
  public const DATE_WINDOW_WEEKS_EIGHT = 'WEEKS_EIGHT';
  
  public const DATE_WINDOW_WEEKS_TWELVE = 'WEEKS_TWELVE';
  
  public $dateWindow;
  
  public $spend;
  
  public $startDate;

  
  public function setDateWindow($dateWindow)
  {
    $this->dateWindow = $dateWindow;
  }
  
  public function getDateWindow()
  {
    return $this->dateWindow;
  }
  public function setSpend($spend)
  {
    $this->spend = $spend;
  }
  public function getSpend()
  {
    return $this->spend;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(TvCampaignTimepoint::class, 'Google_Service_Dfareporting_TvCampaignTimepoint');

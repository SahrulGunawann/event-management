<?php


namespace Google\Service\SASPortalTesting;

class SasPortalChannelWithScore extends \Google\Model
{
  protected $frequencyRangeType = SasPortalFrequencyRange::class;
  protected $frequencyRangeDataType = '';
  
  public $score;

  
  public function setFrequencyRange(SasPortalFrequencyRange $frequencyRange)
  {
    $this->frequencyRange = $frequencyRange;
  }
  
  public function getFrequencyRange()
  {
    return $this->frequencyRange;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(SasPortalChannelWithScore::class, 'Google_Service_SASPortalTesting_SasPortalChannelWithScore');

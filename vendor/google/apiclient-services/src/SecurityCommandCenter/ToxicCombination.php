<?php


namespace Google\Service\SecurityCommandCenter;

class ToxicCombination extends \Google\Collection
{
  protected $collection_key = 'relatedFindings';
  
  public $attackExposureScore;
  
  public $relatedFindings;

  public function setAttackExposureScore($attackExposureScore)
  {
    $this->attackExposureScore = $attackExposureScore;
  }
  public function getAttackExposureScore()
  {
    return $this->attackExposureScore;
  }
  
  public function setRelatedFindings($relatedFindings)
  {
    $this->relatedFindings = $relatedFindings;
  }
  
  public function getRelatedFindings()
  {
    return $this->relatedFindings;
  }
}


class_alias(ToxicCombination::class, 'Google_Service_SecurityCommandCenter_ToxicCombination');

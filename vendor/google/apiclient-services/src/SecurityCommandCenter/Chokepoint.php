<?php


namespace Google\Service\SecurityCommandCenter;

class Chokepoint extends \Google\Collection
{
  protected $collection_key = 'relatedFindings';
  
  public $relatedFindings;

  
  public function setRelatedFindings($relatedFindings)
  {
    $this->relatedFindings = $relatedFindings;
  }
  
  public function getRelatedFindings()
  {
    return $this->relatedFindings;
  }
}


class_alias(Chokepoint::class, 'Google_Service_SecurityCommandCenter_Chokepoint');

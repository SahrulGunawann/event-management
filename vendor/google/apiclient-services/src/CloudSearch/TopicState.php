<?php


namespace Google\Service\CloudSearch;

class TopicState extends \Google\Model
{
  
  public $labelIdMessageCount;
  
  public $numConstituents;

  
  public function setLabelIdMessageCount($labelIdMessageCount)
  {
    $this->labelIdMessageCount = $labelIdMessageCount;
  }
  
  public function getLabelIdMessageCount()
  {
    return $this->labelIdMessageCount;
  }
  
  public function setNumConstituents($numConstituents)
  {
    $this->numConstituents = $numConstituents;
  }
  
  public function getNumConstituents()
  {
    return $this->numConstituents;
  }
}


class_alias(TopicState::class, 'Google_Service_CloudSearch_TopicState');

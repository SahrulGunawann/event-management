<?php


namespace Google\Service\Bigquery;

class Entry extends \Google\Model
{
  
  public $itemCount;
  
  public $predictedLabel;

  
  public function setItemCount($itemCount)
  {
    $this->itemCount = $itemCount;
  }
  
  public function getItemCount()
  {
    return $this->itemCount;
  }
  
  public function setPredictedLabel($predictedLabel)
  {
    $this->predictedLabel = $predictedLabel;
  }
  
  public function getPredictedLabel()
  {
    return $this->predictedLabel;
  }
}


class_alias(Entry::class, 'Google_Service_Bigquery_Entry');

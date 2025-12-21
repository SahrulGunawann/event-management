<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfoStringFieldInfo extends \Google\Model
{
  
  public $averageLength;
  
  public $maxLength;
  
  public $minLength;

  public function setAverageLength($averageLength)
  {
    $this->averageLength = $averageLength;
  }
  public function getAverageLength()
  {
    return $this->averageLength;
  }
  
  public function setMaxLength($maxLength)
  {
    $this->maxLength = $maxLength;
  }
  
  public function getMaxLength()
  {
    return $this->maxLength;
  }
  
  public function setMinLength($minLength)
  {
    $this->minLength = $minLength;
  }
  
  public function getMinLength()
  {
    return $this->minLength;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfoStringFieldInfo::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfoStringFieldInfo');

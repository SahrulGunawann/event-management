<?php


namespace Google\Service\Datastream;

class CdcStrategy extends \Google\Model
{
  protected $mostRecentStartPositionType = MostRecentStartPosition::class;
  protected $mostRecentStartPositionDataType = '';
  protected $nextAvailableStartPositionType = NextAvailableStartPosition::class;
  protected $nextAvailableStartPositionDataType = '';
  protected $specificStartPositionType = SpecificStartPosition::class;
  protected $specificStartPositionDataType = '';

  
  public function setMostRecentStartPosition(MostRecentStartPosition $mostRecentStartPosition)
  {
    $this->mostRecentStartPosition = $mostRecentStartPosition;
  }
  
  public function getMostRecentStartPosition()
  {
    return $this->mostRecentStartPosition;
  }
  
  public function setNextAvailableStartPosition(NextAvailableStartPosition $nextAvailableStartPosition)
  {
    $this->nextAvailableStartPosition = $nextAvailableStartPosition;
  }
  
  public function getNextAvailableStartPosition()
  {
    return $this->nextAvailableStartPosition;
  }
  
  public function setSpecificStartPosition(SpecificStartPosition $specificStartPosition)
  {
    $this->specificStartPosition = $specificStartPosition;
  }
  
  public function getSpecificStartPosition()
  {
    return $this->specificStartPosition;
  }
}


class_alias(CdcStrategy::class, 'Google_Service_Datastream_CdcStrategy');

<?php


namespace Google\Service\Transcoder;

class InputAttributes extends \Google\Collection
{
  protected $collection_key = 'trackDefinitions';
  protected $trackDefinitionsType = TrackDefinition::class;
  protected $trackDefinitionsDataType = 'array';

  
  public function setTrackDefinitions($trackDefinitions)
  {
    $this->trackDefinitions = $trackDefinitions;
  }
  
  public function getTrackDefinitions()
  {
    return $this->trackDefinitions;
  }
}


class_alias(InputAttributes::class, 'Google_Service_Transcoder_InputAttributes');

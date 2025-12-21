<?php


namespace Google\Service\Transcoder;

class JobConfig extends \Google\Collection
{
  protected $collection_key = 'spriteSheets';
  protected $adBreaksType = AdBreak::class;
  protected $adBreaksDataType = 'array';
  protected $editListType = EditAtom::class;
  protected $editListDataType = 'array';
  protected $elementaryStreamsType = ElementaryStream::class;
  protected $elementaryStreamsDataType = 'array';
  protected $encryptionsType = Encryption::class;
  protected $encryptionsDataType = 'array';
  protected $inputsType = Input::class;
  protected $inputsDataType = 'array';
  protected $manifestsType = Manifest::class;
  protected $manifestsDataType = 'array';
  protected $muxStreamsType = MuxStream::class;
  protected $muxStreamsDataType = 'array';
  protected $outputType = Output::class;
  protected $outputDataType = '';
  protected $overlaysType = Overlay::class;
  protected $overlaysDataType = 'array';
  protected $pubsubDestinationType = PubsubDestination::class;
  protected $pubsubDestinationDataType = '';
  protected $spriteSheetsType = SpriteSheet::class;
  protected $spriteSheetsDataType = 'array';

  
  public function setAdBreaks($adBreaks)
  {
    $this->adBreaks = $adBreaks;
  }
  
  public function getAdBreaks()
  {
    return $this->adBreaks;
  }
  
  public function setEditList($editList)
  {
    $this->editList = $editList;
  }
  
  public function getEditList()
  {
    return $this->editList;
  }
  
  public function setElementaryStreams($elementaryStreams)
  {
    $this->elementaryStreams = $elementaryStreams;
  }
  
  public function getElementaryStreams()
  {
    return $this->elementaryStreams;
  }
  
  public function setEncryptions($encryptions)
  {
    $this->encryptions = $encryptions;
  }
  
  public function getEncryptions()
  {
    return $this->encryptions;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setManifests($manifests)
  {
    $this->manifests = $manifests;
  }
  
  public function getManifests()
  {
    return $this->manifests;
  }
  
  public function setMuxStreams($muxStreams)
  {
    $this->muxStreams = $muxStreams;
  }
  
  public function getMuxStreams()
  {
    return $this->muxStreams;
  }
  
  public function setOutput(Output $output)
  {
    $this->output = $output;
  }
  
  public function getOutput()
  {
    return $this->output;
  }
  
  public function setOverlays($overlays)
  {
    $this->overlays = $overlays;
  }
  
  public function getOverlays()
  {
    return $this->overlays;
  }
  
  public function setPubsubDestination(PubsubDestination $pubsubDestination)
  {
    $this->pubsubDestination = $pubsubDestination;
  }
  
  public function getPubsubDestination()
  {
    return $this->pubsubDestination;
  }
  
  public function setSpriteSheets($spriteSheets)
  {
    $this->spriteSheets = $spriteSheets;
  }
  
  public function getSpriteSheets()
  {
    return $this->spriteSheets;
  }
}


class_alias(JobConfig::class, 'Google_Service_Transcoder_JobConfig');

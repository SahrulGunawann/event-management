<?php


namespace Google\Service\Transcoder;

class AudioChannel extends \Google\Collection
{
  protected $collection_key = 'inputs';
  protected $inputsType = AudioChannelInput::class;
  protected $inputsDataType = 'array';

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
}


class_alias(AudioChannel::class, 'Google_Service_Transcoder_AudioChannel');

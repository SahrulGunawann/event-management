<?php


namespace Google\Service\Texttospeech;

class SynthesisInput extends \Google\Model
{
  protected $customPronunciationsType = CustomPronunciations::class;
  protected $customPronunciationsDataType = '';
  
  public $markup;
  protected $multiSpeakerMarkupType = MultiSpeakerMarkup::class;
  protected $multiSpeakerMarkupDataType = '';
  
  public $prompt;
  
  public $ssml;
  
  public $text;

  
  public function setCustomPronunciations(CustomPronunciations $customPronunciations)
  {
    $this->customPronunciations = $customPronunciations;
  }
  
  public function getCustomPronunciations()
  {
    return $this->customPronunciations;
  }
  
  public function setMarkup($markup)
  {
    $this->markup = $markup;
  }
  
  public function getMarkup()
  {
    return $this->markup;
  }
  
  public function setMultiSpeakerMarkup(MultiSpeakerMarkup $multiSpeakerMarkup)
  {
    $this->multiSpeakerMarkup = $multiSpeakerMarkup;
  }
  
  public function getMultiSpeakerMarkup()
  {
    return $this->multiSpeakerMarkup;
  }
  
  public function setPrompt($prompt)
  {
    $this->prompt = $prompt;
  }
  
  public function getPrompt()
  {
    return $this->prompt;
  }
  
  public function setSsml($ssml)
  {
    $this->ssml = $ssml;
  }
  
  public function getSsml()
  {
    return $this->ssml;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(SynthesisInput::class, 'Google_Service_Texttospeech_SynthesisInput');

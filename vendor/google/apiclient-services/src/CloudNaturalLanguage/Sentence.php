<?php


namespace Google\Service\CloudNaturalLanguage;

class Sentence extends \Google\Model
{
  protected $sentimentType = Sentiment::class;
  protected $sentimentDataType = '';
  protected $textType = TextSpan::class;
  protected $textDataType = '';

  
  public function setSentiment(Sentiment $sentiment)
  {
    $this->sentiment = $sentiment;
  }
  
  public function getSentiment()
  {
    return $this->sentiment;
  }
  
  public function setText(TextSpan $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Sentence::class, 'Google_Service_CloudNaturalLanguage_Sentence');

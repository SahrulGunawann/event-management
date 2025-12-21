<?php


namespace Google\Service\CloudNaturalLanguage;

class AnalyzeSentimentResponse extends \Google\Collection
{
  protected $collection_key = 'sentences';
  protected $documentSentimentType = Sentiment::class;
  protected $documentSentimentDataType = '';
  
  public $languageCode;
  
  public $languageSupported;
  protected $sentencesType = Sentence::class;
  protected $sentencesDataType = 'array';

  
  public function setDocumentSentiment(Sentiment $documentSentiment)
  {
    $this->documentSentiment = $documentSentiment;
  }
  
  public function getDocumentSentiment()
  {
    return $this->documentSentiment;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLanguageSupported($languageSupported)
  {
    $this->languageSupported = $languageSupported;
  }
  
  public function getLanguageSupported()
  {
    return $this->languageSupported;
  }
  
  public function setSentences($sentences)
  {
    $this->sentences = $sentences;
  }
  
  public function getSentences()
  {
    return $this->sentences;
  }
}


class_alias(AnalyzeSentimentResponse::class, 'Google_Service_CloudNaturalLanguage_AnalyzeSentimentResponse');

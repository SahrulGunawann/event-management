<?php


namespace Google\Service\CloudNaturalLanguage;

class AnalyzeSyntaxResponse extends \Google\Collection
{
  protected $collection_key = 'tokens';
  
  public $language;
  protected $sentencesType = Sentence::class;
  protected $sentencesDataType = 'array';
  protected $tokensType = Token::class;
  protected $tokensDataType = 'array';

  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setSentences($sentences)
  {
    $this->sentences = $sentences;
  }
  
  public function getSentences()
  {
    return $this->sentences;
  }
  
  public function setTokens($tokens)
  {
    $this->tokens = $tokens;
  }
  
  public function getTokens()
  {
    return $this->tokens;
  }
}


class_alias(AnalyzeSyntaxResponse::class, 'Google_Service_CloudNaturalLanguage_AnalyzeSyntaxResponse');

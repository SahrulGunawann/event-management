<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CharsToIgnore extends \Google\Model
{
  
  public const COMMON_CHARACTERS_TO_IGNORE_COMMON_CHARS_TO_IGNORE_UNSPECIFIED = 'COMMON_CHARS_TO_IGNORE_UNSPECIFIED';
  
  public const COMMON_CHARACTERS_TO_IGNORE_NUMERIC = 'NUMERIC';
  
  public const COMMON_CHARACTERS_TO_IGNORE_ALPHA_UPPER_CASE = 'ALPHA_UPPER_CASE';
  
  public const COMMON_CHARACTERS_TO_IGNORE_ALPHA_LOWER_CASE = 'ALPHA_LOWER_CASE';
  
  public const COMMON_CHARACTERS_TO_IGNORE_PUNCTUATION = 'PUNCTUATION';
  
  public const COMMON_CHARACTERS_TO_IGNORE_WHITESPACE = 'WHITESPACE';
  
  public $charactersToSkip;
  
  public $commonCharactersToIgnore;

  
  public function setCharactersToSkip($charactersToSkip)
  {
    $this->charactersToSkip = $charactersToSkip;
  }
  
  public function getCharactersToSkip()
  {
    return $this->charactersToSkip;
  }
  
  public function setCommonCharactersToIgnore($commonCharactersToIgnore)
  {
    $this->commonCharactersToIgnore = $commonCharactersToIgnore;
  }
  
  public function getCommonCharactersToIgnore()
  {
    return $this->commonCharactersToIgnore;
  }
}


class_alias(GooglePrivacyDlpV2CharsToIgnore::class, 'Google_Service_DLP_GooglePrivacyDlpV2CharsToIgnore');

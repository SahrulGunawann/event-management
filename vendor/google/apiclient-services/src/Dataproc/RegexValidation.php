<?php


namespace Google\Service\Dataproc;

class RegexValidation extends \Google\Collection
{
  protected $collection_key = 'regexes';
  
  public $regexes;

  
  public function setRegexes($regexes)
  {
    $this->regexes = $regexes;
  }
  
  public function getRegexes()
  {
    return $this->regexes;
  }
}


class_alias(RegexValidation::class, 'Google_Service_Dataproc_RegexValidation');

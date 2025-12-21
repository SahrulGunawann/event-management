<?php


namespace Google\Service\Speech;

class ABNFGrammar extends \Google\Collection
{
  protected $collection_key = 'abnfStrings';
  
  public $abnfStrings;

  
  public function setAbnfStrings($abnfStrings)
  {
    $this->abnfStrings = $abnfStrings;
  }
  
  public function getAbnfStrings()
  {
    return $this->abnfStrings;
  }
}


class_alias(ABNFGrammar::class, 'Google_Service_Speech_ABNFGrammar');

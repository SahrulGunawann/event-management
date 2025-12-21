<?php


namespace Google\Service\Docs;

class SubstringMatchCriteria extends \Google\Model
{
  
  public $matchCase;
  
  public $searchByRegex;
  
  public $text;

  
  public function setMatchCase($matchCase)
  {
    $this->matchCase = $matchCase;
  }
  
  public function getMatchCase()
  {
    return $this->matchCase;
  }
  
  public function setSearchByRegex($searchByRegex)
  {
    $this->searchByRegex = $searchByRegex;
  }
  
  public function getSearchByRegex()
  {
    return $this->searchByRegex;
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


class_alias(SubstringMatchCriteria::class, 'Google_Service_Docs_SubstringMatchCriteria');

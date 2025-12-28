<?php


namespace Google\Service\Translate;

class GlossaryEntry extends \Google\Model
{
  
  public $description;
  
  public $name;
  protected $termsPairType = GlossaryTermsPair::class;
  protected $termsPairDataType = '';
  protected $termsSetType = GlossaryTermsSet::class;
  protected $termsSetDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTermsPair(GlossaryTermsPair $termsPair)
  {
    $this->termsPair = $termsPair;
  }
  
  public function getTermsPair()
  {
    return $this->termsPair;
  }
  
  public function setTermsSet(GlossaryTermsSet $termsSet)
  {
    $this->termsSet = $termsSet;
  }
  
  public function getTermsSet()
  {
    return $this->termsSet;
  }
}


class_alias(GlossaryEntry::class, 'Google_Service_Translate_GlossaryEntry');

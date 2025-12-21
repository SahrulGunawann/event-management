<?php


namespace Google\Service\Translate;

class Glossary extends \Google\Model
{
  
  public $displayName;
  
  public $endTime;
  
  public $entryCount;
  protected $inputConfigType = GlossaryInputConfig::class;
  protected $inputConfigDataType = '';
  protected $languageCodesSetType = LanguageCodesSet::class;
  protected $languageCodesSetDataType = '';
  protected $languagePairType = LanguageCodePair::class;
  protected $languagePairDataType = '';
  
  public $name;
  
  public $submitTime;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEntryCount($entryCount)
  {
    $this->entryCount = $entryCount;
  }
  
  public function getEntryCount()
  {
    return $this->entryCount;
  }
  
  public function setInputConfig(GlossaryInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setLanguageCodesSet(LanguageCodesSet $languageCodesSet)
  {
    $this->languageCodesSet = $languageCodesSet;
  }
  
  public function getLanguageCodesSet()
  {
    return $this->languageCodesSet;
  }
  
  public function setLanguagePair(LanguageCodePair $languagePair)
  {
    $this->languagePair = $languagePair;
  }
  
  public function getLanguagePair()
  {
    return $this->languagePair;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubmitTime($submitTime)
  {
    $this->submitTime = $submitTime;
  }
  
  public function getSubmitTime()
  {
    return $this->submitTime;
  }
}


class_alias(Glossary::class, 'Google_Service_Translate_Glossary');

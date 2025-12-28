<?php


namespace Google\Service\Docs;

class ReplaceNamedRangeContentRequest extends \Google\Model
{
  
  public $namedRangeId;
  
  public $namedRangeName;
  protected $tabsCriteriaType = TabsCriteria::class;
  protected $tabsCriteriaDataType = '';
  
  public $text;

  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
  }
  
  public function setNamedRangeName($namedRangeName)
  {
    $this->namedRangeName = $namedRangeName;
  }
  
  public function getNamedRangeName()
  {
    return $this->namedRangeName;
  }
  
  public function setTabsCriteria(TabsCriteria $tabsCriteria)
  {
    $this->tabsCriteria = $tabsCriteria;
  }
  
  public function getTabsCriteria()
  {
    return $this->tabsCriteria;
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


class_alias(ReplaceNamedRangeContentRequest::class, 'Google_Service_Docs_ReplaceNamedRangeContentRequest');

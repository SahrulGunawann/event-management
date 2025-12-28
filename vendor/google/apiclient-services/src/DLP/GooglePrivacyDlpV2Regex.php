<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Regex extends \Google\Collection
{
  protected $collection_key = 'groupIndexes';
  
  public $groupIndexes;
  
  public $pattern;

  
  public function setGroupIndexes($groupIndexes)
  {
    $this->groupIndexes = $groupIndexes;
  }
  
  public function getGroupIndexes()
  {
    return $this->groupIndexes;
  }
  
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  
  public function getPattern()
  {
    return $this->pattern;
  }
}


class_alias(GooglePrivacyDlpV2Regex::class, 'Google_Service_DLP_GooglePrivacyDlpV2Regex');

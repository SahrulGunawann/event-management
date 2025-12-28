<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileStoreCollection extends \Google\Model
{
  protected $includeRegexesType = GooglePrivacyDlpV2FileStoreRegexes::class;
  protected $includeRegexesDataType = '';
  protected $includeTagsType = GooglePrivacyDlpV2TagFilters::class;
  protected $includeTagsDataType = '';

  
  public function setIncludeRegexes(GooglePrivacyDlpV2FileStoreRegexes $includeRegexes)
  {
    $this->includeRegexes = $includeRegexes;
  }
  
  public function getIncludeRegexes()
  {
    return $this->includeRegexes;
  }
  
  public function setIncludeTags(GooglePrivacyDlpV2TagFilters $includeTags)
  {
    $this->includeTags = $includeTags;
  }
  
  public function getIncludeTags()
  {
    return $this->includeTags;
  }
}


class_alias(GooglePrivacyDlpV2FileStoreCollection::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileStoreCollection');

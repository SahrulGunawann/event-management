<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TagFilters extends \Google\Collection
{
  protected $collection_key = 'tagFilters';
  protected $tagFiltersType = GooglePrivacyDlpV2TagFilter::class;
  protected $tagFiltersDataType = 'array';

  
  public function setTagFilters($tagFilters)
  {
    $this->tagFilters = $tagFilters;
  }
  
  public function getTagFilters()
  {
    return $this->tagFilters;
  }
}


class_alias(GooglePrivacyDlpV2TagFilters::class, 'Google_Service_DLP_GooglePrivacyDlpV2TagFilters');

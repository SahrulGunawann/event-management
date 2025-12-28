<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAnswerSuggestedQueryAnswerCard extends \Google\Collection
{
  protected $collection_key = 'suggestedQueryCategory';
  protected $suggestedQueryCategoryType = EnterpriseTopazSidekickAnswerSuggestedQueryCategory::class;
  protected $suggestedQueryCategoryDataType = 'array';

  
  public function setSuggestedQueryCategory($suggestedQueryCategory)
  {
    $this->suggestedQueryCategory = $suggestedQueryCategory;
  }
  
  public function getSuggestedQueryCategory()
  {
    return $this->suggestedQueryCategory;
  }
}


class_alias(EnterpriseTopazSidekickAnswerSuggestedQueryAnswerCard::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAnswerSuggestedQueryAnswerCard');

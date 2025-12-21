<?php


namespace Google\Service\CloudNaturalLanguage;

class ModerateTextResponse extends \Google\Collection
{
  protected $collection_key = 'moderationCategories';
  
  public $languageCode;
  
  public $languageSupported;
  protected $moderationCategoriesType = ClassificationCategory::class;
  protected $moderationCategoriesDataType = 'array';

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLanguageSupported($languageSupported)
  {
    $this->languageSupported = $languageSupported;
  }
  
  public function getLanguageSupported()
  {
    return $this->languageSupported;
  }
  
  public function setModerationCategories($moderationCategories)
  {
    $this->moderationCategories = $moderationCategories;
  }
  
  public function getModerationCategories()
  {
    return $this->moderationCategories;
  }
}


class_alias(ModerateTextResponse::class, 'Google_Service_CloudNaturalLanguage_ModerateTextResponse');

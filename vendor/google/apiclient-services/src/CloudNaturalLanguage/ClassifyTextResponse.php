<?php


namespace Google\Service\CloudNaturalLanguage;

class ClassifyTextResponse extends \Google\Collection
{
  protected $collection_key = 'categories';
  protected $categoriesType = ClassificationCategory::class;
  protected $categoriesDataType = 'array';
  
  public $languageCode;
  
  public $languageSupported;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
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
}


class_alias(ClassifyTextResponse::class, 'Google_Service_CloudNaturalLanguage_ClassifyTextResponse');

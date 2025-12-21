<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1ClaimReview extends \Google\Model
{
  
  public $languageCode;
  protected $publisherType = GoogleFactcheckingFactchecktoolsV1alpha1Publisher::class;
  protected $publisherDataType = '';
  
  public $reviewDate;
  
  public $textualRating;
  
  public $title;
  
  public $url;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setPublisher(GoogleFactcheckingFactchecktoolsV1alpha1Publisher $publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
  
  public function setReviewDate($reviewDate)
  {
    $this->reviewDate = $reviewDate;
  }
  
  public function getReviewDate()
  {
    return $this->reviewDate;
  }
  
  public function setTextualRating($textualRating)
  {
    $this->textualRating = $textualRating;
  }
  
  public function getTextualRating()
  {
    return $this->textualRating;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1ClaimReview::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1ClaimReview');

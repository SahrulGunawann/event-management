<?php


namespace Google\Service\Merchant;

class MerchantReviewAttributes extends \Google\Model
{
  
  public const COLLECTION_METHOD_COLLECTION_METHOD_UNSPECIFIED = 'COLLECTION_METHOD_UNSPECIFIED';
  
  public const COLLECTION_METHOD_MERCHANT_UNSOLICITED = 'MERCHANT_UNSOLICITED';
  
  public const COLLECTION_METHOD_POINT_OF_SALE = 'POINT_OF_SALE';
  
  public const COLLECTION_METHOD_AFTER_FULFILLMENT = 'AFTER_FULFILLMENT';
  
  public $collectionMethod;
  
  public $content;
  
  public $isAnonymous;
  
  public $maxRating;
  
  public $merchantDisplayName;
  
  public $merchantId;
  
  public $merchantLink;
  
  public $merchantRatingLink;
  
  public $minRating;
  
  public $rating;
  
  public $reviewCountry;
  
  public $reviewLanguage;
  
  public $reviewTime;
  
  public $reviewerId;
  
  public $reviewerUsername;
  
  public $title;

  
  public function setCollectionMethod($collectionMethod)
  {
    $this->collectionMethod = $collectionMethod;
  }
  
  public function getCollectionMethod()
  {
    return $this->collectionMethod;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setIsAnonymous($isAnonymous)
  {
    $this->isAnonymous = $isAnonymous;
  }
  
  public function getIsAnonymous()
  {
    return $this->isAnonymous;
  }
  
  public function setMaxRating($maxRating)
  {
    $this->maxRating = $maxRating;
  }
  
  public function getMaxRating()
  {
    return $this->maxRating;
  }
  
  public function setMerchantDisplayName($merchantDisplayName)
  {
    $this->merchantDisplayName = $merchantDisplayName;
  }
  
  public function getMerchantDisplayName()
  {
    return $this->merchantDisplayName;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMerchantLink($merchantLink)
  {
    $this->merchantLink = $merchantLink;
  }
  
  public function getMerchantLink()
  {
    return $this->merchantLink;
  }
  
  public function setMerchantRatingLink($merchantRatingLink)
  {
    $this->merchantRatingLink = $merchantRatingLink;
  }
  
  public function getMerchantRatingLink()
  {
    return $this->merchantRatingLink;
  }
  
  public function setMinRating($minRating)
  {
    $this->minRating = $minRating;
  }
  
  public function getMinRating()
  {
    return $this->minRating;
  }
  public function setRating($rating)
  {
    $this->rating = $rating;
  }
  public function getRating()
  {
    return $this->rating;
  }
  
  public function setReviewCountry($reviewCountry)
  {
    $this->reviewCountry = $reviewCountry;
  }
  
  public function getReviewCountry()
  {
    return $this->reviewCountry;
  }
  
  public function setReviewLanguage($reviewLanguage)
  {
    $this->reviewLanguage = $reviewLanguage;
  }
  
  public function getReviewLanguage()
  {
    return $this->reviewLanguage;
  }
  
  public function setReviewTime($reviewTime)
  {
    $this->reviewTime = $reviewTime;
  }
  
  public function getReviewTime()
  {
    return $this->reviewTime;
  }
  
  public function setReviewerId($reviewerId)
  {
    $this->reviewerId = $reviewerId;
  }
  
  public function getReviewerId()
  {
    return $this->reviewerId;
  }
  
  public function setReviewerUsername($reviewerUsername)
  {
    $this->reviewerUsername = $reviewerUsername;
  }
  
  public function getReviewerUsername()
  {
    return $this->reviewerUsername;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(MerchantReviewAttributes::class, 'Google_Service_Merchant_MerchantReviewAttributes');

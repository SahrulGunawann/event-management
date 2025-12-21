<?php


namespace Google\Service\Merchant;

class ProductReviewAttributes extends \Google\Collection
{
  
  public const COLLECTION_METHOD_COLLECTION_METHOD_UNSPECIFIED = 'COLLECTION_METHOD_UNSPECIFIED';
  
  public const COLLECTION_METHOD_UNSOLICITED = 'UNSOLICITED';
  
  public const COLLECTION_METHOD_POST_FULFILLMENT = 'POST_FULFILLMENT';
  protected $collection_key = 'skus';
  
  public $aggregatorName;
  
  public $asins;
  
  public $brands;
  
  public $collectionMethod;
  
  public $cons;
  
  public $content;
  
  public $gtins;
  
  public $isIncentivizedReview;
  
  public $isSpam;
  
  public $isVerifiedPurchase;
  
  public $maxRating;
  
  public $minRating;
  
  public $mpns;
  
  public $productLinks;
  
  public $productNames;
  
  public $pros;
  
  public $publisherFavicon;
  
  public $publisherName;
  
  public $rating;
  
  public $reviewCountry;
  
  public $reviewLanguage;
  protected $reviewLinkType = ReviewLink::class;
  protected $reviewLinkDataType = '';
  
  public $reviewTime;
  
  public $reviewerId;
  
  public $reviewerImageLinks;
  
  public $reviewerIsAnonymous;
  
  public $reviewerUsername;
  
  public $skus;
  
  public $subclientName;
  
  public $title;
  
  public $transactionId;

  
  public function setAggregatorName($aggregatorName)
  {
    $this->aggregatorName = $aggregatorName;
  }
  
  public function getAggregatorName()
  {
    return $this->aggregatorName;
  }
  
  public function setAsins($asins)
  {
    $this->asins = $asins;
  }
  
  public function getAsins()
  {
    return $this->asins;
  }
  
  public function setBrands($brands)
  {
    $this->brands = $brands;
  }
  
  public function getBrands()
  {
    return $this->brands;
  }
  
  public function setCollectionMethod($collectionMethod)
  {
    $this->collectionMethod = $collectionMethod;
  }
  
  public function getCollectionMethod()
  {
    return $this->collectionMethod;
  }
  
  public function setCons($cons)
  {
    $this->cons = $cons;
  }
  
  public function getCons()
  {
    return $this->cons;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGtins($gtins)
  {
    $this->gtins = $gtins;
  }
  
  public function getGtins()
  {
    return $this->gtins;
  }
  
  public function setIsIncentivizedReview($isIncentivizedReview)
  {
    $this->isIncentivizedReview = $isIncentivizedReview;
  }
  
  public function getIsIncentivizedReview()
  {
    return $this->isIncentivizedReview;
  }
  
  public function setIsSpam($isSpam)
  {
    $this->isSpam = $isSpam;
  }
  
  public function getIsSpam()
  {
    return $this->isSpam;
  }
  
  public function setIsVerifiedPurchase($isVerifiedPurchase)
  {
    $this->isVerifiedPurchase = $isVerifiedPurchase;
  }
  
  public function getIsVerifiedPurchase()
  {
    return $this->isVerifiedPurchase;
  }
  
  public function setMaxRating($maxRating)
  {
    $this->maxRating = $maxRating;
  }
  
  public function getMaxRating()
  {
    return $this->maxRating;
  }
  
  public function setMinRating($minRating)
  {
    $this->minRating = $minRating;
  }
  
  public function getMinRating()
  {
    return $this->minRating;
  }
  
  public function setMpns($mpns)
  {
    $this->mpns = $mpns;
  }
  
  public function getMpns()
  {
    return $this->mpns;
  }
  
  public function setProductLinks($productLinks)
  {
    $this->productLinks = $productLinks;
  }
  
  public function getProductLinks()
  {
    return $this->productLinks;
  }
  
  public function setProductNames($productNames)
  {
    $this->productNames = $productNames;
  }
  
  public function getProductNames()
  {
    return $this->productNames;
  }
  
  public function setPros($pros)
  {
    $this->pros = $pros;
  }
  
  public function getPros()
  {
    return $this->pros;
  }
  
  public function setPublisherFavicon($publisherFavicon)
  {
    $this->publisherFavicon = $publisherFavicon;
  }
  
  public function getPublisherFavicon()
  {
    return $this->publisherFavicon;
  }
  
  public function setPublisherName($publisherName)
  {
    $this->publisherName = $publisherName;
  }
  
  public function getPublisherName()
  {
    return $this->publisherName;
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
  
  public function setReviewLink(ReviewLink $reviewLink)
  {
    $this->reviewLink = $reviewLink;
  }
  
  public function getReviewLink()
  {
    return $this->reviewLink;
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
  
  public function setReviewerImageLinks($reviewerImageLinks)
  {
    $this->reviewerImageLinks = $reviewerImageLinks;
  }
  
  public function getReviewerImageLinks()
  {
    return $this->reviewerImageLinks;
  }
  
  public function setReviewerIsAnonymous($reviewerIsAnonymous)
  {
    $this->reviewerIsAnonymous = $reviewerIsAnonymous;
  }
  
  public function getReviewerIsAnonymous()
  {
    return $this->reviewerIsAnonymous;
  }
  
  public function setReviewerUsername($reviewerUsername)
  {
    $this->reviewerUsername = $reviewerUsername;
  }
  
  public function getReviewerUsername()
  {
    return $this->reviewerUsername;
  }
  
  public function setSkus($skus)
  {
    $this->skus = $skus;
  }
  
  public function getSkus()
  {
    return $this->skus;
  }
  
  public function setSubclientName($subclientName)
  {
    $this->subclientName = $subclientName;
  }
  
  public function getSubclientName()
  {
    return $this->subclientName;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
}


class_alias(ProductReviewAttributes::class, 'Google_Service_Merchant_ProductReviewAttributes');

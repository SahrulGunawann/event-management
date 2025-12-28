<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkup extends \Google\Collection
{
  protected $collection_key = 'claimAppearances';
  
  public $claimAppearances;
  protected $claimAuthorType = GoogleFactcheckingFactchecktoolsV1alpha1ClaimAuthor::class;
  protected $claimAuthorDataType = '';
  
  public $claimDate;
  
  public $claimFirstAppearance;
  
  public $claimLocation;
  
  public $claimReviewed;
  protected $ratingType = GoogleFactcheckingFactchecktoolsV1alpha1ClaimRating::class;
  protected $ratingDataType = '';
  
  public $url;

  
  public function setClaimAppearances($claimAppearances)
  {
    $this->claimAppearances = $claimAppearances;
  }
  
  public function getClaimAppearances()
  {
    return $this->claimAppearances;
  }
  
  public function setClaimAuthor(GoogleFactcheckingFactchecktoolsV1alpha1ClaimAuthor $claimAuthor)
  {
    $this->claimAuthor = $claimAuthor;
  }
  
  public function getClaimAuthor()
  {
    return $this->claimAuthor;
  }
  
  public function setClaimDate($claimDate)
  {
    $this->claimDate = $claimDate;
  }
  
  public function getClaimDate()
  {
    return $this->claimDate;
  }
  
  public function setClaimFirstAppearance($claimFirstAppearance)
  {
    $this->claimFirstAppearance = $claimFirstAppearance;
  }
  
  public function getClaimFirstAppearance()
  {
    return $this->claimFirstAppearance;
  }
  
  public function setClaimLocation($claimLocation)
  {
    $this->claimLocation = $claimLocation;
  }
  
  public function getClaimLocation()
  {
    return $this->claimLocation;
  }
  
  public function setClaimReviewed($claimReviewed)
  {
    $this->claimReviewed = $claimReviewed;
  }
  
  public function getClaimReviewed()
  {
    return $this->claimReviewed;
  }
  
  public function setRating(GoogleFactcheckingFactchecktoolsV1alpha1ClaimRating $rating)
  {
    $this->rating = $rating;
  }
  
  public function getRating()
  {
    return $this->rating;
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


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkup::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkup');

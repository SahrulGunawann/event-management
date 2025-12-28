<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1Claim extends \Google\Collection
{
  protected $collection_key = 'claimReview';
  
  public $claimDate;
  protected $claimReviewType = GoogleFactcheckingFactchecktoolsV1alpha1ClaimReview::class;
  protected $claimReviewDataType = 'array';
  
  public $claimant;
  
  public $text;

  
  public function setClaimDate($claimDate)
  {
    $this->claimDate = $claimDate;
  }
  
  public function getClaimDate()
  {
    return $this->claimDate;
  }
  
  public function setClaimReview($claimReview)
  {
    $this->claimReview = $claimReview;
  }
  
  public function getClaimReview()
  {
    return $this->claimReview;
  }
  
  public function setClaimant($claimant)
  {
    $this->claimant = $claimant;
  }
  
  public function getClaimant()
  {
    return $this->claimant;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1Claim::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1Claim');

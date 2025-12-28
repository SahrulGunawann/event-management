<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1ListClaimReviewMarkupPagesResponse extends \Google\Collection
{
  protected $collection_key = 'claimReviewMarkupPages';
  protected $claimReviewMarkupPagesType = GoogleFactcheckingFactchecktoolsV1alpha1ClaimReviewMarkupPage::class;
  protected $claimReviewMarkupPagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setClaimReviewMarkupPages($claimReviewMarkupPages)
  {
    $this->claimReviewMarkupPages = $claimReviewMarkupPages;
  }
  
  public function getClaimReviewMarkupPages()
  {
    return $this->claimReviewMarkupPages;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1ListClaimReviewMarkupPagesResponse::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1ListClaimReviewMarkupPagesResponse');

<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaLinkProposalStatusDetails extends \Google\Model
{
  
  public $linkProposalInitiatingProduct;
  
  public $linkProposalState;
  
  public $requestorEmail;

  
  public function setLinkProposalInitiatingProduct($linkProposalInitiatingProduct)
  {
    $this->linkProposalInitiatingProduct = $linkProposalInitiatingProduct;
  }
  
  public function getLinkProposalInitiatingProduct()
  {
    return $this->linkProposalInitiatingProduct;
  }
  
  public function setLinkProposalState($linkProposalState)
  {
    $this->linkProposalState = $linkProposalState;
  }
  
  public function getLinkProposalState()
  {
    return $this->linkProposalState;
  }
  
  public function setRequestorEmail($requestorEmail)
  {
    $this->requestorEmail = $requestorEmail;
  }
  
  public function getRequestorEmail()
  {
    return $this->requestorEmail;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaLinkProposalStatusDetails::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaLinkProposalStatusDetails');

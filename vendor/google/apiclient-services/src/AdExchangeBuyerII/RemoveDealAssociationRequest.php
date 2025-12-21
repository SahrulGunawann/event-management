<?php


namespace Google\Service\AdExchangeBuyerII;

class RemoveDealAssociationRequest extends \Google\Model
{
  protected $associationType = CreativeDealAssociation::class;
  protected $associationDataType = '';

  
  public function setAssociation(CreativeDealAssociation $association)
  {
    $this->association = $association;
  }
  
  public function getAssociation()
  {
    return $this->association;
  }
}


class_alias(RemoveDealAssociationRequest::class, 'Google_Service_AdExchangeBuyerII_RemoveDealAssociationRequest');

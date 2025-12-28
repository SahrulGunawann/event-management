<?php


namespace Google\Service\Iam;

class Saml extends \Google\Model
{
  
  public $idpMetadataXml;

  
  public function setIdpMetadataXml($idpMetadataXml)
  {
    $this->idpMetadataXml = $idpMetadataXml;
  }
  
  public function getIdpMetadataXml()
  {
    return $this->idpMetadataXml;
  }
}


class_alias(Saml::class, 'Google_Service_Iam_Saml');

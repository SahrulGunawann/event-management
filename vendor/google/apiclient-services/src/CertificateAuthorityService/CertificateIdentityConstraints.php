<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateIdentityConstraints extends \Google\Model
{
  
  public $allowSubjectAltNamesPassthrough;
  
  public $allowSubjectPassthrough;
  protected $celExpressionType = Expr::class;
  protected $celExpressionDataType = '';

  
  public function setAllowSubjectAltNamesPassthrough($allowSubjectAltNamesPassthrough)
  {
    $this->allowSubjectAltNamesPassthrough = $allowSubjectAltNamesPassthrough;
  }
  
  public function getAllowSubjectAltNamesPassthrough()
  {
    return $this->allowSubjectAltNamesPassthrough;
  }
  
  public function setAllowSubjectPassthrough($allowSubjectPassthrough)
  {
    $this->allowSubjectPassthrough = $allowSubjectPassthrough;
  }
  
  public function getAllowSubjectPassthrough()
  {
    return $this->allowSubjectPassthrough;
  }
  
  public function setCelExpression(Expr $celExpression)
  {
    $this->celExpression = $celExpression;
  }
  
  public function getCelExpression()
  {
    return $this->celExpression;
  }
}


class_alias(CertificateIdentityConstraints::class, 'Google_Service_CertificateAuthorityService_CertificateIdentityConstraints');

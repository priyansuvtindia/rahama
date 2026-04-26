<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $language = $this->session->userdata('language')?$this->session->userdata('language'):'english';
        $this->lang->load("site",$language);
    }

	public function index()
	{
		$this->load->view('common/header');
		$this->load->view('index',$data);
		$this->load->view('common/footer');
	}
	// about us
	public function history	()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='history'")->row_array();
		$this->load->view('common/header');
		$this->load->view('history',$data);
		$this->load->view('common/footer');
	}
	
	public function vision()
	{
	    // $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='vision'")->row_array();
		$data['vission'] = $this->db->query("SELECT * FROM pages WHERE slug='vission'")->row_array();
		$data['mission'] = $this->db->query("SELECT * FROM pages WHERE slug='mission'")->row_array();
		$this->load->view('common/header');
		$this->load->view('vision',$data);
		$this->load->view('common/footer');
	}
	
	public function publication()
	{
		$data['data'] = $this->db->query("SELECT * FROM publication ")->result_array();
		$this->load->view('common/header');
		$this->load->view('publication',$data);
		$this->load->view('common/footer');
	}
	
	public function library()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='library'")->row_array();
		$this->load->view('common/header');
		$this->load->view('library',$data);
		$this->load->view('common/footer');
	}

	// Principal
	public function principal()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='principal'")->row_array();
		$this->load->view('common/header');
		$this->load->view('principal',$data);
		$this->load->view('common/footer');
	}
	public function succession()
	{
		$data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='succession'")->row_array();
		$this->load->view('common/header');
		$this->load->view('succession',$data);
		$this->load->view('common/footer');
	}
	
	// Academics
	public function student()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='student'")->row_array();
		$this->load->view('common/header');
		$this->load->view('student',$data);
		$this->load->view('common/footer');
	}
	public function financial()
	{
		$data['data']=$this->db->query("SELECT * FROM pages WHERE slug='financial_status'")->row_array();
		$this->load->view('common/header');
		$this->load->view('financial',$data);
		$this->load->view('common/footer');
	}
	public function academic()
	{
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='academic_calender'")->row_array();
		$this->load->view('common/header');
		$this->load->view('academic',$data);
		$this->load->view('common/footer');
	}
	
	public function course()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='course'")->row_array();
		$this->load->view('common/header');
		$this->load->view('course',$data);
		$this->load->view('common/footer');
	}
	
	// Our Staff
	public function governing()
	{
		$data['governingbody'] = $this->db->query("SELECT * FROM governingbody ORDER BY id DESC")->result_array();

		$this->load->view('common/header');
		$this->load->view('governing',$data);
		$this->load->view('common/footer');
	}
	
	public function department()
	{
		$data['data']=$this->db->query("SELECT * FROM pages WHERE slug='department_staff'")->row_array();
		$this->load->view('common/header');
		$this->load->view('department',$data);
		$this->load->view('common/footer');
	}
	
	// Department
	public function anthropology()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='anthropology'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='anthropology_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='anthropology_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='anthropology_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Anthropology'")->result_array();


				$this->load->view('common/header');
		$this->load->view('anthropology',$data);
		$this->load->view('common/footer');
	}
	
	public function botany()
	{
	   $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='botany'")->row_array();
	   $data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='botany_academic'")->row_array();
	   $data['course']=$this->db->query("SELECT * FROM pages WHERE slug='botany_course'")->row_array();
	   $data['course']=$this->db->query("SELECT * FROM pages WHERE slug='botany_course'")->row_array();
	   $data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='botany_prospect'")->row_array();
	   $data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Science' and subject='Botany'")->result_array();
		$this->load->view('common/header');
		$this->load->view('botany',$data);
		$this->load->view('common/footer');
	}
	
	public function chemistry()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='chemistry'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='chemistry_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='chemistry_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='chemistry_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Science' and subject='Chemistry'")->result_array();
		$this->load->view('common/header');
		$this->load->view('chemistry',$data);
		$this->load->view('common/footer');
	}
	
	public function commerce()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='commerce'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='commerce_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='commerce_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='commerce_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Commerce' and subject='Commerce'")->result_array();
		$this->load->view('common/header');
		$this->load->view('commerce',$data);
		$this->load->view('common/footer');
	}
	
	public function economics()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='economics'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='economics_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='economics_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='economics_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Economics'")->result_array();
		$this->load->view('common/header');
		$this->load->view('economics',$data);
		$this->load->view('common/footer');
	}
	
	public function education()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='education'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='education_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='education_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='education_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Education'")->result_array();
		$this->load->view('common/header');
		$this->load->view('education',$data);
		$this->load->view('common/footer');
	}
	
	public function english()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='english'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='english_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='english_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='English'")->result_array();
		$this->load->view('common/header');
		$this->load->view('english',$data);
		$this->load->view('common/footer');
	}
	public function history2()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='history2'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='history_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='history_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='history_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='History'")->result_array();
		$this->load->view('common/header');
		$this->load->view('history2',$data);
		$this->load->view('common/footer');
	}
	
	public function mathematics()
	{
	    $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='mathematics'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='mathematics_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='mathematics_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='mathematics_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Science' and subject='Mathematics'")->result_array();
		$this->load->view('common/header');
		$this->load->view('mathematics',$data);
		$this->load->view('common/footer');
	}
	public function odia()
	{
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='odia'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='odia_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='odia_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='odia_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Odia'")->result_array();
		$this->load->view('common/header');
		$this->load->view('odia',$data);
		$this->load->view('common/footer');
	}
	public function physics()
	{
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='physics'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='physics_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='physics_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='physics_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Science' and subject='Physics'")->result_array();
		$this->load->view('common/header');
		$this->load->view('physics',$data);
		$this->load->view('common/footer');
	}
	public function political()
	{
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='political'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='political_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='pol_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='political_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Political'")->result_array();
		$this->load->view('common/header');
		$this->load->view('political',$data);
		$this->load->view('common/footer');
	}
	public function psychology()
	{
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='psychology'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='psychology_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Psychology'")->result_array();
		$this->load->view('common/header');
		$this->load->view('psychology',$data);
		$this->load->view('common/footer');
	}
	public function sociology()
	{
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='sociology'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='sociology_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='sociology_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='sociology_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Arts' and subject='Sociology'")->result_array();
		$this->load->view('common/header');
		$this->load->view('sociology',$data);
		$this->load->view('common/footer');
	}
	public function zoology()
	{
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='zoology'")->row_array();
		$data['academic']=$this->db->query("SELECT * FROM pages WHERE slug='zoology_academic'")->row_array();
		$data['course']=$this->db->query("SELECT * FROM pages WHERE slug='zoology_course'")->row_array();
		$data['prospect']=$this->db->query("SELECT * FROM pages WHERE slug='zoology_prospect'")->row_array();
		$data['faculty'] = $this->db->query("SELECT * FROM faculty WHERE department='Science' and subject='ZOOLOGY'")->result_array();
		$this->load->view('common/header');
		$this->load->view('zoology',$data);
		$this->load->view('common/footer');
	}
	
	// Tender
	public function tender()
	{
		$data['row'] = $this->db->query("SELECT * FROM tender ORDER BY id DESC")->result_array();
	    // $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='tender'")->row_array();
		$this->load->view('common/header');
		$this->load->view('tender',$data);
		$this->load->view('common/footer');
	}
	// Gallery
	public function gallery()
	{
		$data['gallery'] = $this->db->query("SELECT * FROM gallery ORDER BY id DESC")->result_array();
		$this->load->view('common/header');
		$this->load->view('gallery',$data);
		$this->load->view('common/footer');
	}
	
	
	public function contactt()
	{
	    
		$this->load->view('common/header');
		$this->load->view('contactt');
		$this->load->view('common/footer');
	}
	function contact_form(){
	    
	    if($this->input->post('submit')){
	        $data = $this->input->post();
	
	        unset($data['submit']);
	        $data['created_date'] = date('Y-m-d h:i:s');
	        $this->db->insert('contact',$data);
	        redirect(base_url('home/contactt?status=success'));
	    }
	    
	}

}




class AboutUsController extends Controller
{
    public function index(){
        return AboutUs::latest()->get();
    }

    public function store(Request $r){
        $data=$r->validate(['title'=>'required','content'=>'required']);
        $data['user_id']=auth()->id();
        return AboutUs::create($data);
    }

    public function update(Request $r,$id){
        $data=AboutUs::findOrFail($id);
        $data->update($r->all());
        return $data;
    }

    public function destroy($id){
        AboutUs::destroy($id);
        return ['message'=>'deleted'];
    }
}
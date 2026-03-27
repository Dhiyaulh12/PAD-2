use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['name','email','google_id','role'];

    public function aboutUs(){
        return $this->hasMany(AboutUs::class);
    }

    public function studentPosts(){
        return $this->hasMany(StudentPost::class);
    }

    public function contents(){
        return $this->hasMany(Content::class);
    }
}
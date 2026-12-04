
public class Course extends CourseInventory {
    private int code;
    private String name;
    private int duration; // months
    private String instructor;

    public Course(int Code,String Name,int Duration,String Instructor){

        setCode(Code);
        setName(Name);
        setDuration(Duration);
        setInstructor(Instructor);

    }
// Getters
    public int getCode(){
        return code;
    }

    public String getName(){
        return name;
    }

    public int getDuration(){
        return duration;
    }

    public String getInstructor(){
        return instructor;
    }

// Setters
    public void setCode(int Code){
        code = Code;
    }

    public void setName(String Name){
        name = Name;
    }

    public void setDuration(int Duration){
        duration = Duration;
    }

    public void setInstructor(String Instructor){
        instructor = Instructor;
    }
    // used in debugging/logging
    public String toString(){
        return code+"   "
        +name+"   "
        +duration+"   "
        +instructor+"   ";
    }
}

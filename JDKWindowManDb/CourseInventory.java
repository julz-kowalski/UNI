import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;


public class CourseInventory {
    // returns empty Course if index invalid, returns
    // null if connection failure
    public static Course getCourse(int id){
        Course course = null;
        String sql = "SELECT * FROM Course WHERE id = ?";
	try (Connection con = dbcon.getConnection()){
	    PreparedStatement ps = con.prepareStatement(sql);
        ps.setInt(1, id);
        ResultSet result = ps.executeQuery();
        result.next();
        int Code = result.getInt("Code");
        String Name = result.getString("Name");
        int Duration = result.getInt("Duration");
        String Instructor = result.getString("Instructor");
        course = new Course(Code, Name, Duration, Instructor);
        ps.close();
            } catch (Exception e){
                System.err.println("index invalid");
                if (e.toString().charAt(23) == 'I') {
                    return new Course(0,"",0,"");
                } else {

                }
                System.err.println("failed to get course: "+e);
                }
                return course;
              }

    public static void updateCourse(int id, Course course){
       	try (Connection con = dbcon.getConnection()){
	    String sql = "UPDATE Course SET Code=?, Name=?, Duration=?, Instructor=? WHERE id=?;";
               PreparedStatement ps = con.prepareStatement(sql);
               ps.setInt(1,course.getCode());
               ps.setString(2,course.getName());
               ps.setInt(3, course.getDuration());
               ps.setString(4, course.getInstructor());
               ps.setInt(5, id);
               System.out.println("query: "+ps.toString());
               ps.executeUpdate();
               ps.close();
    } catch(Exception e){
        System.err.println("failure to update course: "+e);
    }
    }

    public static void addCourse(Course course){
       	try (Connection con = dbcon.getConnection()){
                   String sql = "INSERT INTO Course(Code,Name,Duration,Instructor) VALUES(?,?,?,?)";
                   PreparedStatement ps = con.prepareStatement(sql);
                   ps.setInt(1, course.getCode());
                   ps.setString(2, course.getName());
                   ps.setInt(3, course.getDuration());
                   ps.setString(4, course.getInstructor());
                   ps.executeUpdate();
                   ps.close();
               } catch (Exception e){
                   System.err.println("failed to submit course: "+e);
               }
    }

    public static void removeCourse(int id){
       	try (Connection con = dbcon.getConnection()){
	    String sql = "DELETE FROM Course WHERE id = ?";
               PreparedStatement ps = con.prepareStatement(sql);
               ps.setInt(1, id);
               ps.executeUpdate();
               con.close();

        } catch(Exception e){
            System.err.println("failed to remove Course "+e);
        }
    }
}
